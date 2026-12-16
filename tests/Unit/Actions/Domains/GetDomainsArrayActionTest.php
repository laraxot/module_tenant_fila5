<?php

declare(strict_types=1);

namespace Modules\Tenant\Tests\Unit\Actions\Domains;

use Illuminate\Support\Facades\File;
use Modules\Tenant\Actions\Domains\GetDomainsArrayAction;
use Modules\Tenant\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

it('gets domains array by scanning config directory', function (): void {
    // This test is a bit tricky because recurse() instantiates Filesystem internally
    // and uses config_path().

<<<<<<< HEAD
    $action = new class() extends GetDomainsArrayAction
=======
    $action = new class extends GetDomainsArrayAction
>>>>>>> laraxot/dev
    {
        public function recurse(string $path): array
        {
            return [
                'tenant1' => [],
                'group1' => [
                    'tenant2' => [],
                ],
            ];
        }
    };

    $result = $action->execute();

    Assert::assertCount(2, $result);
    Assert::assertContains(['id' => 'tenant1', 'name' => 'tenant1'], $result);
    Assert::assertContains(['id' => 'tenant2.group1', 'name' => 'tenant2.group1'], $result);
});

it('collapses nested directory structure into dot notation', function (): void {
    $action = app(GetDomainsArrayAction::class);
    $data = [
        'a' => [
            'b' => [
                'c' => [],
            ],
            'd' => [],
        ],
        'e' => [],
    ];

    $result = $action->collapse($data);

    Assert::assertCount(3, $result);
    Assert::assertContains('c.b.a', $result);
    Assert::assertContains('d.a', $result);
    Assert::assertContains('e', $result);
})->group('TENANT-DOMAINS-INV-2', 'TENANT-DOMAINS-INV-3');

/*
 * Un dominio e' una cartella di configurazione del tenant: quella che contiene i suoi file `.php`
 * (`config/local/restaurant/xra.php` -> `restaurant.local`). Le sue sottocartelle (`database/content/pages`,
 * `lang`, ...) non sono domini. Prima contava solo «cartella senza sottocartelle» e l'elenco «Dominio»
 * mostrava `pages.content.database.restaurant.local` e simili (#114).
 */
it('lists only the tenant config folders as domains', function (): void {
    $root = sys_get_temp_dir().'/tenant-domains-'.uniqid();
    foreach (['local/restaurant/database/content/pages', 'local/restaurant/lang/it', 'localhost/database', 'eu/fixcity', 'empty/leaf', 'media.php'] as $dir) {
        File::ensureDirectoryExists($root.'/'.$dir);
    }
    File::put($root.'/local/restaurant/xra.php', '');
    File::put($root.'/local/restaurant/database/content/pages/home.json', '');
    File::put($root.'/localhost/app.php', '');
    File::put($root.'/eu/fixcity/xra.php', '');
    File::put($root.'/media.php/config.php', '');

    try {
        $action = app(GetDomainsArrayAction::class);
        $names = $action->collapse($action->recurse($root));
        sort($names);

        Assert::assertSame(['fixcity.eu', 'localhost', 'restaurant.local'], $names);
    } finally {
        File::deleteDirectory($root);
    }
})->group('TENANT-DOMAINS-INV-1', 'TENANT-DOMAINS-INV-2');
