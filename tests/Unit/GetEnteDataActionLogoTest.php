<?php

declare(strict_types=1);

use Modules\Tenant\Actions\Ente\GetEnteDataAction;
use Modules\Tenant\Tests\TestCase;
use PHPUnit\Framework\Assert;

/*
 * TENANT-ENTE-INV-7: il logo dell'ente e' un percorso del sito o un URL http(s); il resto vale stringa vuota.
 * Contratto: docs/contracts/get-ente-data-action.md
 */

uses(TestCase::class)->group('TENANT-ENTE-INV-7');

it('accepts a site path or an http(s) URL as the authority logo and drops anything else', function (string $logo, string $expected): void {
    config(['ente' => ['name' => 'Comune di Prova', 'logo' => $logo]]);

    Assert::assertSame($expected, app(GetEnteDataAction::class)->execute('it')->logo);
})->with([
    'percorso del sito' => ['/storage/cities/logos/it-roma.svg', '/storage/cities/logos/it-roma.svg'],
    'url https' => ['https://www.comune.roma.it/stemma.png', 'https://www.comune.roma.it/stemma.png'],
    'protocollo relativo' => ['//evil.example/logo.svg', ''],
    'javascript' => ['javascript:alert(1)', ''],
    'virgolette' => ['/storage/x".svg', ''],
    'vuoto' => ['', ''],
]);
