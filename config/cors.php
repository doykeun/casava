<?php

// Pengaturan CORS: mengatur siapa saja yang boleh mengakses API dari luar.
// Nilai "allowed_origins" diisi lewat .env (CORS_ALLOWED_ORIGINS).
$asal = env('CORS_ALLOWED_ORIGINS', '*');

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Ubah tanda koma menjadi daftar; "*" berarti semua domain diizinkan.
    'allowed_origins' => $asal === '*'
        ? ['*']
        : array_map('trim', explode(',', $asal)),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Karena aplikasi Android memakai token (Bearer), cookie tidak diperlukan.
    'supports_credentials' => false,
];
