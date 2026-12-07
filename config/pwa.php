<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Would you like the install button to appear on all pages?
      Set true/false
    |--------------------------------------------------------------------------
    */

    'install-button' => true,

    /*
    |--------------------------------------------------------------------------
    | PWA Manifest Configuration
    |--------------------------------------------------------------------------
    |   php artisan erag:update-manifest
    */

    'manifest' => [
        'name' => 'Powered by Loudimc.com',
        'short_name' => 'CRM',
        'background_color' => '#ffffffff',
        'display' => 'fullscreen',
        'description' => 'Official Crm Software of Loud imc.',
        'theme_color' => '#ffffffff',
        'icons' => [
            [
                'src' => '/icons/icon-192x192.png', // Corrected path
                'sizes' => '192x192',
                'type' => 'image/png',
            ],
            [
                'src' => '/icons/icon-512x512.png', // Corrected path
                'sizes' => '512x512',
                'type' => 'image/png',
            ],
            
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Debug Configuration
    |--------------------------------------------------------------------------
    | Toggles the application's debug mode based on the environment variable
    */

    'debug' => env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Livewire Integration
    |--------------------------------------------------------------------------
    | Set to true if you're using Livewire in your application to enable
    | Livewire-specific PWA optimizations or features.
    */

    'livewire-app' => false,
];