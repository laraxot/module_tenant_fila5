<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit\Actions;

use Illuminate\Support\Facades\File;
use Modules\Tenant\Actions\GetTenantNameAction;
use Modules\Tenant\Tests\TestCase;

uses(TestCase::class);

/*
 * L'action riconosce un tenant solo se esiste la sua cartella di config (`config/<tld>/<dominio>/...`):
 * i test lavorano su una config temporanea con i soli tenant di prova, cosi' il risultato non dipende
 * dai tenant del progetto che ospita il modulo.
 */
beforeEach(function (): void {
    /** @var TestCase $this */
    $this->testDirectory = sys_get_temp_dir().'/tenant-name-config-'.uniqid('', true);
    File::ensureDirectoryExists($this->testDirectory.'/com/example/myapp');
    File::ensureDirectoryExists($this->testDirectory.'/test/myapp');
    $this->app->useConfigPath($this->testDirectory);
});

afterEach(function (): void {
    /** @var TestCase $this */
    $this->setServerNameForTenantTest(null);
    File::deleteDirectory($this->testDirectory);
});

test('get tenant name action returns correct tenant name from server name', function () {
    $this->setServerNameForTenantTest('myapp.example.com');

    $action = new GetTenantNameAction;
    $result = $action->execute();

    expect($result)->toBe('com/example/myapp');
});

test('get tenant name action handles www prefix correctly', function () {
    $this->setServerNameForTenantTest('www.myapp.example.com');

    $action = new GetTenantNameAction;
    $result = $action->execute();

    expect($result)->toBe('com/example/myapp');
});

test('get tenant name action falls back to default when server name is localhost', function () {
    $this->setServerNameForTenantTest('127.0.0.1');

    $action = new GetTenantNameAction;
    $result = $action->execute();

    expect($result)->toBe('localhost');
});

test('get tenant name action uses app url config when server name not set', function () {
    $this->setServerNameForTenantTest(null);
    config(['app.url' => 'https://myapp.test']);

    $action = new GetTenantNameAction;
    $result = $action->execute();

    expect($result)->toBe('test/myapp');
});

test('get tenant name action handles empty app url config', function () {
    $this->setServerNameForTenantTest(null);
    config(['app.url' => '']);

    $action = new GetTenantNameAction;
    $result = $action->execute();

    expect($result)->toBe('localhost');
});
