<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi CORS (Cross-Origin Resource Sharing)
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat mengkonfigurasi pengaturan untuk CORS.
    | '*' mengizinkan semua untuk pengembangan.
    |
    */

    // PERUBAHAN: Ubah ini menjadi ['*'] untuk mengizinkan semua rute
    'paths' => ['*'], 

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'], // <-- Mengizinkan semua domain

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
