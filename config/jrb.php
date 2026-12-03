<?php

return [
    'contact' => [
        'phone' => env('JRB_CONTACT_PHONE'),
        'email' => env('JRB_CONTACT_EMAIL'),
    ],

    'phone_hash_key' => env('JRB_PHONE_HASH_KEY', env('APP_KEY')),

    // slug => label and SLA hours. TO CONFIRM with JRB (placeholder values).
    'case_types' => [
        'unauthorized_collection' => ['label' => 'Unauthorized collection', 'sla_hours' => 24],
        'sticker_sales'           => ['label' => 'Selling stickers',          'sla_hours' => 48],
        'illegal_roadblock'       => ['label' => 'Illegal roadblock',         'sla_hours' => 24],
        'other'                   => ['label' => 'Other',                     'sla_hours' => 72],
    ],

    'no_case_reasons' => [
        'duplicate'        => 'Duplicate report',
        'insufficient'     => 'Insufficient information',
        'not_jrb_matter'   => 'Not a JRB matter',
        'other'            => 'Other',
    ],
];