<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit\Actions;

use Illuminate\Support\Facades\File;
use Modules\Tenant\Actions\GetTenantNameAction;
use Modules\Tenant\Tests\TestCase;

uses(TestCase::class);

/*
 * Il nome del tenant e' una cartella di `config/` che esiste: le cartelle di prova stanno in una radice temporanea,
 * altrimenti il test dipenderebbe dai clienti configurati in questo progetto.
 */
beforeEach(function (): void {
    $this->serverName = $_SERVER['SERVER_NAME'] ?? null;
    $this->configRoot = sys_get_temp_dir().'/tenant_name_'.uniqid('', true);
    File::ensureDirectoryExists($this->configRoot.'/com/example/myapp');
    File::ensureDirectoryExists($this->configRoot.'/test/myapp');
    app()->useConfigPath($this->configRoot);
});

afterEach(function (): void {
    if ($this->serverName === null) {
        unset($_SERVER['SERVER_NAME']);
    } else {
        $_SERVER['SERVER_NAME'] = $this->serverName;
    }
    File::deleteDirectory($this->configRoot);
});

test('get tenant name action returns correct tenant name from server name', function () {
    $_SERVER['SERVER_NAME'] = 'myapp.example.com';

    $action = new GetTenantNameAction;
    $result = $action->execute();

    expect($result)->toBe('com/example/myapp');
});

test('get tenant name action handles www prefix correctly', function () {
    $_SERVER['SERVER_NAME'] = 'www.myapp.example.com';

    $action = new GetTenantNameAction;
    $result = $action->execute();

    expect($result)->toBe('com/example/myapp');
});

test('get tenant name action uses app url when the server name is a local address', function () {
    $_SERVER['SERVER_NAME'] = '127.0.0.1';
    config(['app.url' => 'https://myapp.test']);

    $action = new GetTenantNameAction;
    $result = $action->execute();

    expect($result)->toBe('test/myapp');
});

test('get tenant name action uses app url config when server name not set', function () {
    unset($_SERVER['SERVER_NAME']);
    config(['app.url' => 'https://myapp.test']);

    $action = new GetTenantNameAction;
    $result = $action->execute();

    expect($result)->toBe('test/myapp');
});

test('get tenant name action handles empty app url config', function () {
    unset($_SERVER['SERVER_NAME']);
    config(['app.url' => '']);

    $action = new GetTenantNameAction;
    $result = $action->execute();

    expect($result)->toBe('localhost');
});

test('get tenant name action uses the parent folder when the subdomain has none', function () {
    $_SERVER['SERVER_NAME'] = 'pagina.myapp.example.com';

    expect((new GetTenantNameAction)->execute())->toBe('com/example/myapp');
});

test('get tenant name action falls back to localhost for an unknown host', function () {
    $_SERVER['SERVER_NAME'] = 'sconosciuto.example.org';
    config(['app.url' => 'https://altro.example.org']);

    expect((new GetTenantNameAction)->execute())->toBe('localhost');
});
