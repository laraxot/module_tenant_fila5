<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Modules\Tenant\Filament\Resources\DomainResource;
use Modules\Tenant\Filament\Resources\DomainResource\Schemas\DomainForm;
use Modules\Tenant\Models\Domain;
use Modules\Tenant\Tests\TestCase;

uses(TestCase::class);

/*
 * «Dominio» elenca i domini dei tenant, cioe' le cartelle di configurazione (`config/local/acme`
 * -> `acme.local`), in sola lettura. Mostrava chiavi come `pages.content.database.restaurant.local`
 * e «Crea Domain» chiedeva titolo, marca, categoria e prezzo di un prodotto (festionali/base_restaurant_fila5#114).
 *
 * La config e' temporanea, con un solo tenant di prova e le sue cartelle di dati: il risultato non dipende
 * dai tenant del progetto che ospita il modulo.
 */
it('lists the tenant domains read-only', function (): void {
    $configPath = sys_get_temp_dir().'/tenant-domains-config-'.uniqid('', true);
    File::ensureDirectoryExists($configPath.'/local/acme/database/content/pages');
    File::ensureDirectoryExists($configPath.'/local/acme/lang/it');
    File::put($configPath.'/local/acme/xra.php', "<?php\n\nreturn [];\n");
    File::put($configPath.'/local/acme/database/content/pages/home.json', '{}');
    $this->app->useConfigPath($configPath);

    expect(array_keys(DomainResource::getPages()))->toBe(['index'])
        ->and(array_keys(app(DomainForm::class)->getFormSchema()))->toBe(['name']);

    $names = Domain::query()->pluck('name')->all();

    File::deleteDirectory($configPath);

    expect($names)->toBe(['acme.local']);
});
