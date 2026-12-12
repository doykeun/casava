<?php

use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Laravel\Sanctum\Http\Middleware\AuthenticateSession;
use Laravel\Sanctum\Sanctum;

return [

    /*
    |--------------------------------------------------------------------------
    | Domain Stateful
    |--------------------------------------------------------------------------
    |
    | Permintaan dari domain / host berikut akan menerima cookie autentikasi
    | API stateful. Biasanya ini mencakup domain lokal dan produksi yang
    | mengakses API melalui frontend SPA. Nilainya diatur lewat .env.
    |
    */

    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s',
        'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',
        Sanctum::currentApplicationUrlWithPort(),
        // Sanctum::currentRequestHost(),
    ))),

    /*
    |--------------------------------------------------------------------------
    | Guard Sanctum
    |--------------------------------------------------------------------------
    |
    | Array ini berisi guard autentikasi yang diperiksa saat Sanctum mencoba
    | mengautentikasi permintaan. Jika tidak ada guard yang berhasil, Sanctum
    | akan memakai token Bearer yang ada pada permintaan untuk autentikasi.
    |
    */

    'guard' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Masa Berlaku Token (menit)
    |--------------------------------------------------------------------------
    |
    | Nilai ini menentukan berapa menit sampai token yang diterbitkan dianggap
    | kadaluarsa. Nilai ini menimpa atribut "expires_at" pada token, tetapi
    | sesi pihak pertama (first-party) tidak terpengaruh.
    |
    */

    'expiration' => env('SANCTUM_TOKEN_EXPIRATION'),

    /*
    |--------------------------------------------------------------------------
    | Awalan Token (Prefix)
    |--------------------------------------------------------------------------
    |
    | Sanctum dapat memberi awalan pada token baru untuk memanfaatkan berbagai
    | inisiatif pemindaian keamanan dari platform open source yang memberi
    | tahu pengembang bila mereka men-commit token ke repositori.
    |
    | Lihat: https://docs.github.com/en/code-security/secret-scanning/about-secret-scanning
    |
    */

    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    /*
    |--------------------------------------------------------------------------
    | Middleware Sanctum
    |--------------------------------------------------------------------------
    |
    | Saat mengautentikasi SPA pihak pertama dengan Sanctum, Anda mungkin perlu
    | menyesuaikan sebagian middleware yang dipakai Sanctum saat memproses
    | permintaan. Anda bisa mengubah daftar middleware di bawah sesuai
    | kebutuhan.
    |
    */

    'middleware' => [
        'authenticate_session' => AuthenticateSession::class,
        'encrypt_cookies' => EncryptCookies::class,
        'validate_csrf_token' => ValidateCsrfToken::class,
    ],

];
