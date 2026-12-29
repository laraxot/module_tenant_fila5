<?php

declare(strict_types=1);

return [
    'fields' => [
        'name' => [
            'label' => 'Domain',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Create',
        ],
        'layout' => [
            'label' => 'Layout',
        ],
        'view' => [
            'label' => 'View',
        ],
        'edit' => [
            'label' => 'Edit',
        ],
        'delete' => [
            'label' => 'Delete',
        ],
    ],
    'table' => [
        'empty_heading' => 'No domains',
        'empty_description' => 'There are no domains to show: create the first domain.',
    ],
    'navigation' => [
        'icon' => 'heroicon-o-globe-alt',
    ],
];
