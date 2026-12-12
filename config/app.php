<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nama Aplikasi
    |--------------------------------------------------------------------------
    |
    | Nilai ini adalah nama aplikasi yang dipakai ketika Laravel perlu
    | menampilkan nama aplikasi pada notifikasi atau elemen antarmuka lain.
    |
    */

    'name' => env('APP_NAME', 'CASAVA'),

    /*
    |--------------------------------------------------------------------------
    | Lingkungan Aplikasi (Environment)
    |--------------------------------------------------------------------------
    |
    | Nilai ini menentukan "lingkungan" tempat aplikasi berjalan, misalnya
    | "local" saat pengembangan atau "production" saat sudah online.
    | Aturlah lewat berkas ".env".
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Mode Debug Aplikasi
    |--------------------------------------------------------------------------
    |
    | Saat mode debug aktif, pesan error yang rinci beserta jejak (stack trace)
    | akan ditampilkan. Jika dimatikan, hanya halaman error umum yang tampil.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL Aplikasi
    |--------------------------------------------------------------------------
    |
    | URL ini dipakai console untuk membuat URL saat menjalankan perintah
    | artisan. Isi dengan alamat akar (root) aplikasi.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Zona Waktu Aplikasi
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat menentukan zona waktu bawaan aplikasi yang dipakai
    | oleh fungsi tanggal dan waktu PHP. Untuk aplikasi CASAVA dipakai
    | zona waktu Indonesia (Asia/Jakarta).
    |
    */

    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Bahasa (Locale) Aplikasi
    |--------------------------------------------------------------------------
    |
    | Locale bawaan yang dipakai metode penerjemahan Laravel. Nilainya bisa
    | disetel ke bahasa apa pun yang memiliki berkas terjemahan.
    |
    */

    'locale' => env('APP_LOCALE', 'id'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'id_ID'),

    /*
    |--------------------------------------------------------------------------
    | Kunci Enkripsi
    |--------------------------------------------------------------------------
    |
    | Kunci ini dipakai layanan enkripsi Laravel dan sebaiknya diisi string
    | acak sepanjang 32 karakter agar semua nilai terenkripsi tetap aman.
    | Isilah sebelum aplikasi dipasang (deploy).
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    // Daftar kunci lama yang masih diizinkan untuk membaca data terenkripsi.
    'previous_keys' => [
        ...array_filter(
            explode(',', env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Driver Mode Maintenance
    |--------------------------------------------------------------------------
    |
    | Pengaturan ini menentukan bagaimana status "mode maintenance" disimpan
    | dan dikelola. Driver "file" menyimpan di berkas, sedangkan "cache"
    | memungkinkan pengaturan mode maintenance lintas banyak server.
    |
    | Driver yang didukung: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Catatan: Penyedia Layanan (Service Providers)
    |--------------------------------------------------------------------------
    |
    | Mulai Laravel 11, daftar penyedia layanan tidak lagi ditulis di berkas ini.
    | Penyedia milik aplikasi (seperti AppServiceProvider) didaftarkan lewat
    | berkas "bootstrap/providers.php".
    |
    */

];
