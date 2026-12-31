<?php

return [
    'height'     => [
        'type'     => 'anomaly.field_type.integer',
        'required' => true,
        'config'   => [
            'default_value' => 300,
            'min'           => 200,
            'step'          => 50,
        ],
    ],
    'parse_twig' => [
        'type'   => 'anomaly.field_type.boolean',
        'config' => [
            'default_value' => false,
        ],
    ],
    'safe_mode'  => [
        'type'   => 'anomaly.field_type.boolean',
        'config' => [
            'default_value' => true,
        ],
    ],
];
