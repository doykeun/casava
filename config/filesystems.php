<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Disk Filesystem Bawaan
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat menentukan disk filesystem bawaan yang dipakai
    | framework. Tersedia disk "local" serta berbagai disk berbasis
    | cloud untuk menyimpan berkas aplikasi.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Disk Filesystem
    |--------------------------------------------------------------------------
    |
    | Berikut Anda bisa mengatur sebanyak mungkin disk filesystem, bahkan
    | beberapa disk dengan driver yang sama. Contoh untuk sebagian besar
    | driver penyimpanan yang didukung sudah disiapkan sebagai acuan.
    |
    | Driver yang didukung: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        // Disk "public" dipakai untuk menyimpan gambar produk dan logo usaha.
        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Tautan Simbolik (Symlink)
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat mengatur tautan simbolik yang dibuat saat perintah
    | artisan `storage:link` dijalankan. Kunci array adalah lokasi tautan
    | dan nilainya adalah target tautan tersebut.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
