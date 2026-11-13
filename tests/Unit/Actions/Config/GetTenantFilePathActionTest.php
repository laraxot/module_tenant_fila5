<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit\Actions\Config;

use Mockery\MockInterface;
use Modules\Tenant\Actions\Config\GetTenantFilePathAction;
use Modules\Tenant\Actions\GetTenantNameAction;
use Modules\Tenant\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_put_contents;
use function Safe\unlink;

uses(TestCase::class);

it('gets tenant file path', function (): void {
    /** @var TestCase $this */
    $this->mockService(GetTenantNameAction::class, static function (MockInterface $mock): void {
        $mock->allows(['execute' => 'test-tenant']);
    });

    $result = app(GetTenantFilePathAction::class)->execute('database.php');

    // nei test il percorso punta alla copia del tenant, mai alla configurazione vera del sito
    $expected = GetTenantFilePathAction::sandboxRoot('test-tenant').'/database.php';
    $expected = str_replace(['/', '\\'], [\DIRECTORY_SEPARATOR, \DIRECTORY_SEPARATOR], $expected);

    Assert::assertSame($expected, $result);
    Assert::assertStringNotContainsString(base_path('config/'), $result);
});

it('works on a copy of the tenant folder during tests, never on the real one', function (): void {
    $real = base_path('config/'.app(GetTenantNameAction::class)->execute());
    $path = app(GetTenantFilePathAction::class)->execute('database/content/pages/sandbox-probe.json');

    file_put_contents($path, '{}');

    Assert::assertFileExists($path);
    Assert::assertFileDoesNotExist($real.'/database/content/pages/sandbox-probe.json');
    unlink($path);
});
