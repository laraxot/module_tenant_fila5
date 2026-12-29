<?php

declare(strict_types=1);

// SettingPage des Moduls (BaseSettingPage, Xot). Alle Schlüssel, die AutoLabelAction liest, stehen
// hier: Ohne sie erzeugt das erste Rendern sie mit rohen Werten.
return [
    'navigation' => [
        'label' => 'Einstellungen',
        'group' => 'Konfiguration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Einstellungen',
    'fields' => [
        'title' => [
            'label' => 'Name der Website',
            'placeholder' => 'Der Name, der in den Panels erscheint',
            'helper_text' => 'Markenname: Leiste der Administrationspanels, Titel und Name der Website im Front Office, strukturierte Daten.',
            'tooltip' => '',
            'description' => '',
        ],
        'logo_height' => [
            'label' => 'Höhe des Logos',
            'placeholder' => '2em',
            'helper_text' => 'Höhe des Logos in den Administrationspanels: eine Zahl mit px, em oder rem (z. B. 2em, 32px).',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
    ],
];
