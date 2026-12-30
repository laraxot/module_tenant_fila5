<?php

declare(strict_types=1);

namespace Modules\Tenant\Actions;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use RuntimeException;
use Safe\Exceptions\FilesystemException;
use Spatie\QueueableAction\QueueableAction;

use function Safe\parse_url;
use function Safe\realpath;

/**
 * Ricava il nome tenant dall'host (SERVER_NAME / app.url).
 *
 * Pattern: dominio invertito e slugato (`foo.example.com` → `com/example/foo`), poi lookup
 * in `config/<path>`. Se l'host è un symlink (es. `eu/fixcity` → `local/fixcity`), la chiave
 * di config deve usare il path reale, non l'alias — altrimenti Laravel non trova i file.
 */
class GetTenantNameAction
{
    use QueueableAction;

    private const string DEVELOPMENT_TENANT = 'localhost';

    public function execute(): string
    {
        $default = (string) ($this->envValue('APP_URL') ?? '');

        if (! \is_string($default)) {
            $default = 'localhost';
        }

        $default = $this->hostFromUrl($default);

        $server_name = Str::of($this->getServerName($default))->replace('www.', '')->toString();

        /** @var Collection<int, string> $parts */
        $parts = collect(explode('.', $server_name))
            ->map(fn (string $part): string => Str::slug($part))
            ->reverse()
            ->values();

        return $this->withoutDevelopmentTenant($this->resolveFromParts($parts))
            ?? $this->withoutDevelopmentTenant($this->resolveFromDefaultHost($default))
            ?? $this->fallbackTenant($server_name);
    }

    /**
     * `config/localhost` e' la configurazione di sviluppo (MFA disabled). Fuori local/testing non vale per nessun host:
     * ne' perche' `app.url` e' rimasto `http://localhost`, ne' perche' la richiesta porta `Host: localhost`.
     * Fa eccezione la console senza host: `composer install` e il build girano prima che esista un `.env`.
     */
    private function withoutDevelopmentTenant(?string $tenant): ?string
    {
        if ($tenant !== self::DEVELOPMENT_TENANT || in_array($this->envValue('APP_ENV'), ['local', 'testing'], true)) {
            return $tenant;
        }

        return app()->runningInConsole() && ! $this->hasServerName() ? $tenant : null;
    }

    private function hasServerName(): bool
    {
        $serverName = $_SERVER['SERVER_NAME'] ?? null;

        return \is_string($serverName) && $serverName !== '';
    }

    /**
     * Fallback fail-closed: fuori local/testing un host senza config tenant NON
     * ricade su `localhost` (config/localhost/xra.php dichiara MFA disabled:
     * un dominio nuovo o un deploy senza la cartella tenant spegnerebbe il
     * secondo fattore in silenzio). Meglio un errore esplicito e visibile in
     * health/log che un tenant sbagliato. In console/worker l'host viene da
     * app.url: se la sua config manca, anche il worker si ferma dichiarandolo.
     */
    private function fallbackTenant(string $serverName): string
    {
        if (in_array($this->envValue('APP_ENV'), ['local', 'testing'], true)) {
            return self::DEVELOPMENT_TENANT;
        }

        throw new RuntimeException(
            'Tenant non risolvibile per host ['.$serverName.']: cartella config/<dominio invertito> assente. '.
            'Nessun fallback localhost fuori local/testing (fail-closed MFA).'
        );
    }

    /**
     * @param  Collection<int, string>  $parts
     */
    private function resolveFromParts(Collection $parts): ?string
    {
        // Host vuoto: il percorso sarebbe la cartella `config` stessa, che esiste, e il nome del tenant una stringa vuota.
        if ($parts->implode('') === '') {
            return null;
        }

        $path = $this->buildConfigPath($parts);
        if (file_exists($path)) {
            return $this->tenantNameFromPath($path);
        }

        if ($parts->count() <= 2) {
            return null;
        }

        /** @var Collection<int, string> $shortenedParts */
        $shortenedParts = $parts->slice(0, -1);
        $shortenedPath = $this->buildConfigPath($shortenedParts);

        if (file_exists($shortenedPath)) {
            return $this->tenantNameFromPath($shortenedPath);
        }

        return null;
    }

    private function resolveFromDefaultHost(string $default): ?string
    {
        $defaultPath = implode('/', array_reverse(explode('.', $default)));
        $path = config_path($defaultPath);

        if ($defaultPath === '' || ! file_exists($path)) {
            return null;
        }

        return $this->tenantNameFromPath($path);
    }

    /**
     * Un host può essere un symlink verso la config già caricata da Laravel.
     * La chiave di config usa il path reale (`local/fixcity`), non l'alias (`eu/fixcity`).
     */
    private function tenantNameFromPath(string $path): string
    {
        try {
            $real = realpath($path);
            $configRoot = realpath(config_path());
        } catch (FilesystemException) {
            return $this->logicalTenantName($path);
        }

        $prefix = $configRoot.DIRECTORY_SEPARATOR;
        if (! str_starts_with($real, $prefix)) {
            return $this->logicalTenantName($path);
        }

        return str_replace(DIRECTORY_SEPARATOR, '/', substr($real, strlen($prefix)));
    }

    private function logicalTenantName(string $path): string
    {
        $relative = ltrim(substr($path, strlen(config_path())), DIRECTORY_SEPARATOR);

        return str_replace(DIRECTORY_SEPARATOR, '/', $relative);
    }

    private function getServerName(string $default): string
    {
        $serverName = $_SERVER['SERVER_NAME'] ?? null;
        if (
            \is_string($serverName) &&
                $serverName !== '' &&
                ! \in_array($serverName, ['127.0.0.1', '::1', 'localhost'], true)
        ) {
            return $serverName;
        }

        // `php artisan serve` e proxy inversi lasciano in SERVER_NAME l'indirizzo di bind
        // (127.0.0.1), mentre l'host richiesto arriva solo nell'header Host. Senza leggerlo
        // ogni dominio ricade sul tenant di fallback e le pagine CMS rispondono 404.
        $requestHost = $this->requestHost();
        if ($requestHost !== null) {
            return $requestHost;
        }

        return $default;
    }

    private function requestHost(): ?string
    {
        // In console e code non esiste una richiesta HTTP: niente header Host da leggere.
        if (app()->runningInConsole()) {
            return null;
        }

        try {
            $host = request()->getHost();
        } catch (\Throwable) {
            return null;
        }

        return \is_string($host) && $host !== '' ? $host : null;
    }

    /**
     * `app.url` puo' portare scheme, porta e path (`https://foo.test:8443/app`): il tenant
     * si ricava solo dall'host.
     */
    private function hostFromUrl(string $url): string
    {
        $host = parse_url($url, PHP_URL_HOST);

        return \is_string($host) && $host !== '' ? $host : $url;
    }

    /**
     * @param  Collection<int, string>  $parts
     */
    private function buildConfigPath(Collection $parts): string
    {
        return config_path($parts->implode(DIRECTORY_SEPARATOR));
    }

    /**
     * env() is empty when config is cached (.env not loaded) and config()
     * is not ready while config files load: fall back to parsing .env.
     */
    private function envValue(string $key): ?string
    {
        $value = $_SERVER[$key] ?? $_ENV[$key] ?? env($key);
        if (is_string($value) && $value !== '') {
            return $value;
        }
        $envFile = dirname(__DIR__, 4).'/.env';
        if (! is_file($envFile)) {
            return null;
        }
        foreach (file($envFile, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
            if (str_starts_with($line, $key.'=')) {
                return trim(substr($line, strlen($key) + 1), chr(32).chr(34).chr(39));
            }
        }
        return null;
    }
}
