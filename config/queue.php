<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nama Koneksi Antrean (Queue) Bawaan
    |--------------------------------------------------------------------------
    |
    | Antrean Laravel mendukung banyak backend melalui satu API yang seragam,
    | sehingga Anda bisa memakai tiap backend dengan sintaks yang sama.
    | Koneksi antrean bawaan ditentukan di bawah.
    |
    */

    'default' => env('QUEUE_CONNECTION', 'sync'),

    /*
    |--------------------------------------------------------------------------
    | Koneksi Antrean
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat mengatur opsi koneksi untuk setiap backend antrean
    | yang dipakai aplikasi. Contoh konfigurasi disediakan untuk tiap
    | backend yang didukung Laravel. Anda juga bebas menambah lagi.
    |
    | Driver: "sync", "database", "beanstalkd", "sqs", "redis", "null"
    |
    */

    'connections' => [

        'sync' => [
            'driver' => 'sync',
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => env('DB_QUEUE', 'default'),
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
            'after_commit' => false,
        ],

        'beanstalkd' => [
            'driver' => 'beanstalkd',
            'host' => env('BEANSTALKD_QUEUE_HOST', 'localhost'),
            'queue' => env('BEANSTALKD_QUEUE', 'default'),
            'retry_after' => (int) env('BEANSTALKD_QUEUE_RETRY_AFTER', 90),
            'block_for' => 0,
            'after_commit' => false,
        ],

        'sqs' => [
            'driver' => 'sqs',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue' => env('SQS_QUEUE', 'default'),
            'suffix' => env('SQS_SUFFIX'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'after_commit' => false,
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_QUEUE_CONNECTION', 'default'),
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),
            'block_for' => null,
            'after_commit' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Pengelompokan Job (Batching)
    |--------------------------------------------------------------------------
    |
    | Opsi berikut mengatur database dan tabel yang menyimpan informasi
    | pengelompokan job. Opsi ini bisa diubah ke koneksi dan tabel
    | mana pun yang sudah didefinisikan pada aplikasi Anda.
    |
    */

    'batching' => [
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'job_batches',
    ],

    /*
    |--------------------------------------------------------------------------
    | Job Antrean yang Gagal
    |--------------------------------------------------------------------------
    |
    | Opsi berikut mengatur perilaku pencatatan job antrean yang gagal agar
    | Anda bisa mengendalikan bagaimana dan di mana job gagal disimpan.
    | Laravel menyediakan penyimpanan berkas atau database.
    |
    | Driver yang didukung: "database-uuids", "dynamodb", "file", "null"
    |
    */

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'failed_jobs',
    ],

];
