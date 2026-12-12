<?php

return [

    // Menentukan cara aplikasi memeriksa identitas pengguna secara bawaan.
    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    // "Guard" = cara memverifikasi pengguna.
    // - web   : memakai sesi (untuk halaman web).
    // - sanctum: memakai token Bearer (untuk aplikasi Android).
    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'sanctum' => [
            'driver' => 'sanctum',
            'provider' => null,
        ],
    ],

    // "Provider" = sumber data pengguna. Di sini memakai model Pengguna kita.
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            // Model pengguna aplikasi CASAVA (nama tabel: pengguna).
            'model' => App\Models\Pengguna::class,
        ],
    ],

    // Pengaturan reset kata sandi (tidak dipakai di aplikasi ini, tetap disiapkan).
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),
];
