<?php

declare(strict_types=1);

use Modules\Tenant\Filament\Resources\DomainResource;
use Modules\Tenant\Filament\Resources\DomainResource\Schemas\DomainForm;
use Modules\Tenant\Models\Domain;
use Modules\Tenant\Tests\TestCase;

uses(TestCase::class);

/*
 * «Dominio» elenca i domini dei tenant, cioe' le cartelle di configurazione (`config/local/restaurant`
 * -> `restaurant.local`), in sola lettura. Mostrava chiavi come `pages.content.database.restaurant.local`
 * e «Crea Domain» chiedeva titolo, marca, categoria e prezzo di un prodotto (#114).
 */
it('lists the tenant domains read-only', function (): void {
    expect(array_keys(DomainResource::getPages()))->toBe(['index'])
        ->and(array_keys(app(DomainForm::class)->getFormSchema()))->toBe(['name']);

    $names = Domain::query()->pluck('name')->all();

    // `config/it/quaeris` nel progetto Quaeris, `config/local/restaurant` in un altro: conta che la cartella diventi un dominio.
    expect($names)->not->toBeEmpty();
    foreach ($names as $name) {
        expect($name)->not->toContain('database')->not->toContain('.php');
    }
});
