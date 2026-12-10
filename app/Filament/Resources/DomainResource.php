<?php

declare(strict_types=1);

namespace Modules\Tenant\Filament\Resources;

use Modules\Tenant\Filament\Resources\DomainResource\Pages\ListDomains;
use Modules\Tenant\Models\Domain;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Override;

class DomainResource extends XotBaseResource
{
    protected static ?string $model = Domain::class;

    /**
     * @return array<string, mixed>
     */
    #[Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[Override]
    public static function getPages(): array
    {
        return [
            // Solo elenco: i domini sono le cartelle di configurazione dei tenant (`config/<tld>/<nome>`),
            // letti da GetDomainsArrayAction. Si aggiungono creando la cartella, non da un form: il vecchio
            // «Crea Domain» chiedeva titolo, marca, prezzo di un prodotto e non salvava nulla (#114).
            'index' => ListDomains::route('/'),
        ];
    }
}
