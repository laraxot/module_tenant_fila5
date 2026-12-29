<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit;

use Modules\Tenant\Actions\GetTenantNameAction;
use Modules\Tenant\Tests\TestCase;
use PHPUnit\Framework\Assert;
use RuntimeException;

uses(TestCase::class);

/*
 * Fallback tenant fail-closed: un host sconosciuto fuori local/testing NON deve
 * ricadere sul tenant `localhost` (config/localhost/xra.php: MFA disabled).
 * Il dominio staging quaeris.3viso.net risolve su config/net/3viso versionata.
 */

function tenantNameForHost(string $host, string $env): string
{
    $previousServerName = $_SERVER['SERVER_NAME'] ?? null;
    $previousEnv = app()->environment();

    $_SERVER['SERVER_NAME'] = $host;
    app()->detectEnvironment(static fn (): string => $env);

    try {
        return app(GetTenantNameAction::class)->execute();
    } finally {
        if ($previousServerName === null) {
            unset($_SERVER['SERVER_NAME']);
        } else {
            $_SERVER['SERVER_NAME'] = $previousServerName;
        }
        app()->detectEnvironment(static fn (): string => $previousEnv);
    }
}

it('risolve quaeris.3viso.net sul tenant versionato net/3viso', function (): void {
    Assert::assertSame('net/3viso', tenantNameForHost('quaeris.3viso.net', 'staging'));
});

it('host sconosciuto in staging/production: eccezione, niente fallback localhost', function (string $env): void {
    tenantNameForHost('sconosciuto.example.org', $env);
})->with(['staging', 'production'])->throws(RuntimeException::class);

it('host sconosciuto in production con APP_URL rimasto su localhost: eccezione', function (): void {
    config()->set('app.url', 'http://localhost');
    tenantNameForHost('sconosciuto.example.org', 'production');
})->throws(RuntimeException::class);

it('un host sconosciuto resta sul tenant di app.url, se e\' configurato', function (): void {
    config(['app.url' => 'https://3viso.net']);

    Assert::assertSame('net/3viso', tenantNameForHost('sconosciuto.example.org', 'production'));
});

it('Host localhost in produzione non apre la configurazione di sviluppo', function (): void {
    config(['app.url' => 'https://3viso.net']);

    Assert::assertSame('net/3viso', tenantNameForHost('localhost', 'production'));
});

it('console senza host e senza app.url (composer install, build): il comando parte', function (): void {
    config(['app.url' => 'http://localhost']);

    Assert::assertSame('localhost', tenantNameForHost('', 'production'));
});

it('host sconosciuto in local/testing: fallback localhost invariato', function (string $env): void {
    Assert::assertSame('localhost', tenantNameForHost('sconosciuto.example.org', $env));
})->with(['local', 'testing']);

it('xra net/3viso: MFA required di default, disabled solo da env esplicita', function (): void {
    $path = config_path('net/3viso/xra.php');
    Assert::assertFileExists($path);

    $previous = $_ENV['TENANT_3VISO_MFA_MODE'] ?? null;
    unset($_ENV['TENANT_3VISO_MFA_MODE'], $_SERVER['TENANT_3VISO_MFA_MODE']);
    try {
        /** @var array{multi_factor_authentication: string} $config */
        $config = require $path;
        Assert::assertIsArray($config);
        Assert::assertSame('required', $config['multi_factor_authentication']);
    } finally {
        if ($previous !== null) {
            $_ENV['TENANT_3VISO_MFA_MODE'] = $previous;
        }
    }
});
