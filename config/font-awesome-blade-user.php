<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Rendering Mode
    |--------------------------------------------------------------------------
    | webfonts = classic <i class="fa-...">
    | svg      = inline SVG rendering (host icons internally)
    */
    'mode' => 'webfonts',

    /*
    |--------------------------------------------------------------------------
    | Defaults
    |--------------------------------------------------------------------------
    */
    'default_style' => 'solid',
    'default_family' => 'classic',

    /*
    |--------------------------------------------------------------------------
    | Allowed Styles
    |--------------------------------------------------------------------------
    | Only these styles will be loaded and usable.
    */
    'allowed_styles' => [
        'solid',
        'regular',
        'brands',
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed Families
    |--------------------------------------------------------------------------
    */
    'allowed_families' => [
        'classic',
        'sharp',
    ],

    /*
    |--------------------------------------------------------------------------
    | Automatically Inject CSS
    |--------------------------------------------------------------------------
    */
    'auto_inject' => true,

    /*
    |--------------------------------------------------------------------------
    | SVG Mode Configuration
    |--------------------------------------------------------------------------
    */
    'svg' => [
        'disk' => 'local',
        'path' => 'vendor/font-awesome-blade/svgs', // storage/app/vendor/font-awesome-blade/svgs
        'cache' => true,

        // download defaults
        'download' => [
            'ref' => '7.x', // branch or tag
            'styles' => ['brands', 'solid', 'regular'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Premium (Reserved for future)
    |--------------------------------------------------------------------------
    */
    'premium' => [
        'enabled' => false,
        'license_key' => env('FA_BLADE_LICENSE_KEY'),
        'allow_pro_styles' => false,
    ],
];
