<?php

declare(strict_types=1);

namespace Modules\Tenant\Enums;

/**
 * Funzioni accendibili per ditta (ex Platform/AccountFeatures iTER7):
 * configurazione del tenant, mai pannelli per settore. Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 */
enum TenantFeature: string
{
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
