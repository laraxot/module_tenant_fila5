<?php

declare(strict_types=1);

namespace Modules\Tenant\Actions\Config;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\File;
use InvalidArgumentException;
use Modules\Tenant\Actions\GetTenantNameAction;
use Spatie\QueueableAction\QueueableAction;

use function Safe\getmypid;

/**
 * Percorso di un file della configurazione del sito (tenant): `config/<tenant>/<file>`.
 *
 * Durante i test (APP_ENV=testing) il percorso punta a una COPIA della cartella del tenant, una per
 * processo, in `storage/framework/testing/tenant-config/<pid>/<tenant>`, cancellata alla fine del
 * processo. I test leggono le stesse pagine e impostazioni del sito ma non possono modificarle:
 * prima i test del modulo Cms salvavano pagine finte ("Updated Title") e riscrivevano
 * `appearance.php` nella configurazione vera del sito (12/11/2026).
 * Per disattivarlo in un test che deve vedere il percorso vero: config(['tenant.config_sandbox' => false]).
 */
class GetTenantFilePathAction
{
    use QueueableAction;

    /** @var array<string, string> cartella copiata per tenant, nel processo corrente */
    private static array $sandboxes = [];

    public function execute(string $filename): string
    {
        $normalizedFilename = str_replace('\\', '/', $filename);
        if (str_starts_with($normalizedFilename, '/') || str_contains($filename, "\0") || in_array('..', explode('/', $normalizedFilename), true)) {
            throw new InvalidArgumentException('Tenant filename must be a relative path without traversal segments.');
        }

        $tenantName = app(GetTenantNameAction::class)->execute();
        $root = self::usesSandbox() ? self::sandboxRoot($tenantName) : base_path('config/'.$tenantName);
        $path = $root.'/'.$filename;

        return str_replace(['/', '\\'], [\DIRECTORY_SEPARATOR, \DIRECTORY_SEPARATOR], $path);
    }

    public static function usesSandbox(): bool
    {
        return app()->runningUnitTests() && config('tenant.config_sandbox', true) !== false;
    }

    /** Copia della cartella del tenant per questo processo (creata al primo uso). */
    public static function sandboxRoot(string $tenantName): string
    {
        if (isset(self::$sandboxes[$tenantName])) {
            return self::$sandboxes[$tenantName];
        }

        $processDir = storage_path('framework/testing/tenant-config/'.getmypid());
        $root = $processDir.'/'.$tenantName;
        $source = base_path('config/'.$tenantName);
        if (! File::isDirectory($root)) {
            File::ensureDirectoryExists($root);
            if (File::isDirectory($source)) {
                File::copyDirectory($source, $root);
            }
            if (self::$sandboxes === []) {
                // a fine processo il container e le facade non ci sono più: Filesystem diretto
                register_shutdown_function(static function () use ($processDir): void {
                    (new Filesystem)->deleteDirectory($processDir);
                });
            }
        }

        return self::$sandboxes[$tenantName] = $root;
    }
}
