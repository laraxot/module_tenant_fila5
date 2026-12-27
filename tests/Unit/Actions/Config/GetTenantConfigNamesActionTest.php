<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit\Actions\Config;

use Illuminate\Support\Facades\File;
use Modules\Tenant\Actions\Config\GetTenantConfigNamesAction;
use Modules\Tenant\Tests\TestCase;
use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\SplFileInfo;

uses(TestCase::class);

it('gets tenant config names', function (): void {
    $file1 = mock(SplFileInfo::class);
    $file1->allows([
        'getExtension' => 'php',
        'getFilenameWithoutExtension' => 'database',
    ]);

    $file2 = mock(SplFileInfo::class);
    $file2->allows([
        'getExtension' => 'php',
        'getFilenameWithoutExtension' => 'app',
    ]);

    $file3 = mock(SplFileInfo::class);
    $file3->allows([
        'getExtension' => 'txt',
    ]);

    File::shouldReceive('isDirectory')->andReturnTrue();
    File::shouldReceive('files')->andReturn([$file1, $file2, $file3]);

    $result = app(GetTenantConfigNamesAction::class)->execute();

    Assert::assertCount(2, $result);
    Assert::assertSame(['id' => 1, 'name' => 'database'], $result[0]);
    Assert::assertSame(['id' => 2, 'name' => 'app'], $result[1]);
})->group('TENANT-CFG-NAMES-INV-1', 'TENANT-CFG-NAMES-INV-2');

it('returns no config names when the tenant directory is missing', function (): void {
    File::shouldReceive('isDirectory')->andReturnFalse();
    File::shouldReceive('files')->never();

    Assert::assertSame([], app(GetTenantConfigNamesAction::class)->execute());
});
