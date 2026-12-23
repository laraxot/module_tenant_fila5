<?php

declare(strict_types=1);

return [
    'label' => 'Firmenfunktion',
    'values' => [
        'whatsapp_channel' => [
            'label' => 'WhatsApp mit Kunden',
            'color' => 'success',
            'icon' => 'heroicon-o-chat-bubble-left-right',
            'description' => 'WhatsApp-Kanal für Kunden.',
        ],
        'voice_quote' => [
            'label' => 'Angebot per Sprache',
            'color' => 'primary',
            'icon' => 'heroicon-o-microphone',
            'description' => 'Per Sprache diktiertes Angebot.',
        ],
        'photo_quote' => [
            'label' => 'Angebot aus Foto',
            'color' => 'primary',
            'icon' => 'heroicon-o-camera',
            'description' => 'Aus einem Foto erstelltes Angebot.',
        ],
        'offline_field_work' => [
            'label' => 'Arbeit ohne Netz auf der Baustelle',
            'color' => 'warning',
            'icon' => 'heroicon-o-signal-slash',
            'description' => 'Baustellenarbeit auch ohne Verbindung.',
        ],
        'electronic_invoicing' => [
            'label' => 'Elektronische Rechnung',
            'color' => 'info',
            'icon' => 'heroicon-o-document-text',
            'description' => 'Elektronische SDI-Rechnung.',
        ],
        'van_warehouse' => [
            'label' => 'Transporter-Lager',
            'color' => 'info',
            'icon' => 'heroicon-o-truck',
            'description' => 'Material im Transporter.',
        ],
        'customer_guest_link' => [
            'label' => 'Kundenlink ohne Konto',
            'color' => 'success',
            'icon' => 'heroicon-o-link',
            'description' => 'Einfacher Link für den Kunden, ohne Konto.',
        ],
        'deal_pipeline' => [
            'label' => 'Aufträge in Vorbereitung',
            'color' => 'primary',
            'icon' => 'heroicon-o-funnel',
            'description' => 'Deal-Pipeline in Customer.',
        ],
    ],
];
