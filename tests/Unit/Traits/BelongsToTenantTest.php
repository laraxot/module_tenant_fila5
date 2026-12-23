<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Tenant\Models\Tenant;
use Modules\Tenant\Support\TenantContext;
use Modules\Tenant\Tests\Fixtures\Traits\BelongsToTenantProbe;
use Modules\Tenant\Tests\TestCase;

uses(TestCase::class);

/*
 * Contratto di `BelongsToTenant`: isola i dati di una ditta da quelli delle altre.
 * Il modulo e' condiviso: qui nessun modello di dominio lo usa, altrove si'. Non si cancella perche' "non usato":
 * questo test e' il suo consumatore (story Tenant 0062). Tabella in SQLite in memoria, nessun dato reale.
 */
beforeEach(function (): void {
    TenantContext::clear();
    config([
        'database.connections.tenant_probe' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ],
    ]);
    Schema::connection('tenant_probe')->create('tenant_phpstan_trait_probes', static function (Blueprint $table): void {
        $table->id();
        $table->string('name')->nullable();
        $table->unsignedBigInteger('tenant_id')->nullable();
        $table->string('created_by')->nullable();
        $table->string('updated_by')->nullable();
        $table->timestamps();
    });

    foreach ([1 => 'ditta uno', 2 => 'ditta due'] as $tenantId => $name) {
        TenantContext::set($tenantId);
        BelongsToTenantProbe::query()->create(['name' => $name]);
    }
    TenantContext::clear();
});

afterEach(function (): void {
    TenantContext::clear();
});

it('mostra solo le righe della ditta corrente', function (): void {
    TenantContext::set(1);

    expect(BelongsToTenantProbe::query()->pluck('name')->all())->toBe(['ditta uno']);
});

it('assegna la ditta corrente alle righe nuove, senza sovrascrivere quella indicata', function (): void {
    TenantContext::set(2);

    expect(BelongsToTenantProbe::query()->create(['name' => 'nuova'])->tenant_id)->toEqual(2)
        ->and(BelongsToTenantProbe::query()->create(['name' => 'altra', 'tenant_id' => 1])->tenant_id)->toEqual(1);
});

it('non modifica ne\' cancella le righe di un\'altra ditta', function (): void {
    TenantContext::set(1);
    BelongsToTenantProbe::query()->update(['name' => 'cambiata']);
    BelongsToTenantProbe::query()->delete();
    TenantContext::clear();

    expect(BelongsToTenantProbe::query()->pluck('name')->all())->toBe(['ditta due']);
});

it('esce dal perimetro solo se lo si chiede', function (): void {
    TenantContext::set(1);

    expect(BelongsToTenantProbe::query()->acrossTenants()->count())->toBe(2)
        ->and(TenantContext::acrossTenants(static fn (): int => BelongsToTenantProbe::query()->count()))->toBe(2)
        ->and(BelongsToTenantProbe::query()->count())->toBe(1);
});

it('collega la riga alla sua ditta', function (): void {
    $relation = (new BelongsToTenantProbe)->tenant();

    expect($relation->getRelated()->getTable())->toBe((new Tenant)->getTable())
        ->and($relation->getForeignKeyName())->toBe('tenant_id');
});
