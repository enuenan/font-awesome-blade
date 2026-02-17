<?php

return [
    // All CDN URLs (internal)
    'cdn' => [
        'fontawesome' => 'https://site-assets.fontawesome.com/releases/v7.2.0/css/fontawesome.css',
        'solid'       => 'https://site-assets.fontawesome.com/releases/v7.2.0/css/solid.css',
        'regular'     => 'https://site-assets.fontawesome.com/releases/v7.2.0/css/regular.css',
        'brands'      => 'https://site-assets.fontawesome.com/releases/v7.2.0/css/brands.css',

        // pro examples (keep if you want, but gate later)
        // 'light'    => 'https://.../light.css',
        // 'thin'     => 'https://.../thin.css',
        // 'duotone'  => 'https://.../duotone.css',
    ],

    // Which CDN keys are needed per style
    'cdn_by_style' => [
        'solid'   => ['solid'],
        'regular' => ['regular'],
        'brands'  => ['brands'],

        // pro styles
        'light'   => ['light'],
        'thin'    => ['thin'],
        'duotone' => ['duotone'],
    ],

    // Always include these base CSS files (usually fontawesome.css)
    'cdn_base' => ['fontawesome'],

    // class maps etc...
    'style_class_map' => [
        'solid'   => 'fa-solid',
        'regular' => 'fa-regular',
        'brands'  => 'fa-brands',
        'light'   => 'fa-light',
        'thin'    => 'fa-thin',
        'duotone' => 'fa-duotone',
    ],

    'family_class_map' => [
        'classic' => null,
        'sharp'   => 'fa-sharp',
    ],
];
