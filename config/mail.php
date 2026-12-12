<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mailer Bawaan
    |--------------------------------------------------------------------------
    |
    | Opsi ini mengatur mailer bawaan yang dipakai untuk mengirim semua email,
    | kecuali ada mailer lain yang ditulis khusus saat mengirim pesan.
    | Semua mailer tambahan diatur pada array "mailers" di bawah.
    |
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Mailer
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat mengatur semua mailer yang dipakai aplikasi beserta
    | pengaturannya. Beberapa contoh sudah disiapkan dan Anda bebas
    | menambah mailer baru sesuai kebutuhan.
    |
    | Laravel mendukung banyak driver "transport" email. Anda bisa memilih
    | salah satu untuk dipakai pada mailer di bawah.
    |
    | Yang didukung: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |                "postmark", "resend", "log", "array",
    |                "failover", "roundrobin"
    |
    */

    'mailers' => [

        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'resend' => [
            'transport' => 'resend',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Alamat "From" Global
    |--------------------------------------------------------------------------
    |
    | Anda mungkin ingin semua email yang dikirim aplikasi berasal dari alamat
    | yang sama. Di sini Anda dapat menentukan nama dan alamat yang dipakai
    | secara global untuk semua email yang dikirim aplikasi.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

];
