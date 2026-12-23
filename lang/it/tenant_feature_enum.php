<?php

declare(strict_types=1);

return [
    'label' => 'Funzione della ditta',
    'values' => [
        'whatsapp_channel' => [
            'label' => 'WhatsApp con i clienti',
            'color' => 'success',
            'icon' => 'heroicon-o-chat-bubble-left-right',
            'description' => 'Canale WhatsApp per parlare con i clienti.',
        ],
        'voice_quote' => [
            'label' => 'Preventivo a voce',
            'color' => 'primary',
            'icon' => 'heroicon-o-microphone',
            'description' => 'Preventivo dettato a voce.',
        ],
        'photo_quote' => [
            'label' => 'Preventivo da foto',
            'color' => 'primary',
            'icon' => 'heroicon-o-camera',
            'description' => 'Preventivo preparato da una foto.',
        ],
        'offline_field_work' => [
            'label' => 'Lavoro senza rete in cantiere',
            'color' => 'warning',
            'icon' => 'heroicon-o-signal-slash',
            'description' => 'Lavoro in cantiere anche senza connessione.',
        ],
        'electronic_invoicing' => [
            'label' => 'Fattura elettronica',
            'color' => 'info',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Fatturazione elettronica SDI.',
        ],
        'van_warehouse' => [
            'label' => 'Magazzino furgone',
            'color' => 'info',
            'icon' => 'heroicon-o-truck',
            'description' => 'Materiali caricati sul furgone.',
        ],
        'customer_guest_link' => [
            'label' => 'Link cliente senza account',
            'color' => 'success',
            'icon' => 'heroicon-o-link',
            'description' => 'Link semplice per il cliente, senza account.',
        ],
        'deal_pipeline' => [
            'label' => 'Trattative',
            'color' => 'primary',
            'icon' => 'heroicon-o-funnel',
            'description' => 'Pipeline delle trattative in Customer.',
        ],
    ],
];
