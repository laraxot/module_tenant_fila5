<?php

declare(strict_types=1);

namespace Modules\Tenant\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Traits\EnumTrait;

/**
 * Funzioni accendibili per ditta (ex Platform/AccountFeatures iTER7):
 * configurazione del tenant, mai pannelli per settore. Etichette/colori/
 * icone/descrizioni da traduzioni tenant::tenant_feature_enum.values.*
 * (prototipo Laraxot EnumTrait).
 * Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 */
enum TenantFeatureEnum: string implements HasColor, HasIcon, HasLabel
{
    use EnumTrait;

    case WhatsappChannel = 'whatsapp_channel';
    case VoiceQuote = 'voice_quote';
    case PhotoQuote = 'photo_quote';
    case OfflineFieldWork = 'offline_field_work';
    case ElectronicInvoicing = 'electronic_invoicing';
    case VanWarehouse = 'van_warehouse';
    case CustomerGuestLink = 'customer_guest_link';
    case DealPipeline = 'deal_pipeline';

    /** @return list<string> */
    public static function values(): array
    {
        return array_map(static fn (self $feature): string => $feature->value, self::cases());
    }
}
