<?php

return [
    // user choices
    'default_style' => 'solid',
    'default_family' => 'classic',

    // user policy: which styles are allowed in their project
    'allowed_styles' => [
        'solid',
        'regular',
        'brands',
    ],
    'allowed_families' => ['classic', 'sharp'],

    // auto injection
    'auto_inject' => true,

    // premium gate (more below)
    'premium' => [
        'enabled' => false,
        'license_key' => env('FA_BLADE_LICENSE_KEY'),
        'allow_pro_styles' => false, // light/thin/duotone/sharp-* etc
    ],
];
