<?php

declare(strict_types=1);

return [
    'fields' => [
        'name' => [
            'label' => 'Dominio',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea',
        ],
        'layout' => [
            'label' => 'Vista',
        ],
        'view' => [
            'label' => 'Vedi',
        ],
        'edit' => [
            'label' => 'Modifica',
        ],
        'delete' => [
            'label' => 'Elimina',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun dominio',
        'empty_description' => 'Non ci sono domini da mostrare: crea il primo dominio.',
    ],
    'navigation' => [
        'icon' => 'heroicon-o-globe-alt',
    ],
];
