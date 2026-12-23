<?php

declare(strict_types=1);

/*
 * Default funzioni per ditta (ex Platform iTER7). Migrato da dade1987/gestionale_commesse (iTER7) con permesso dell'autore, adattato ai confini Laraxot.
 * La ditta può accendere/spegnere ogni funzione: vedi
 * TenantFeatureSetting. Niente pannelli per settore.
 */
return [
    'defaults' => [
        'whatsapp_channel' => true,
        'voice_quote' => true,
        'photo_quote' => true,
        'offline_field_work' => false,
        'electronic_invoicing' => true,
        'van_warehouse' => false,
        'customer_guest_link' => true,
        'deal_pipeline' => true,
    ],
];
