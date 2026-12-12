<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Driver Sesi Bawaan
    |--------------------------------------------------------------------------
    |
    | Pengaturan ini menentukan driver sesi bawaan untuk setiap permintaan
    | yang masuk. Laravel mendukung beragam penyimpanan untuk menampung
    | data sesi. Driver "file" dipakai agar tidak perlu tabel database.
    |
    | Driver yang didukung: "file", "cookie", "database", "apc",
    |                       "memcached", "redis", "dynamodb", "array"
    |
    */

    'driver' => env('SESSION_DRIVER', 'file'),

    /*
    |--------------------------------------------------------------------------
    | Masa Berlaku Sesi
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat menentukan berapa menit sesi boleh menganggur
    | sebelum kadaluarsa. Agar sesi langsung berakhir saat browser
    | ditutup, aturlah opsi expire_on_close di bawah.
    |
    */

    'lifetime' => (int) env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    /*
    |--------------------------------------------------------------------------
    | Enkripsi Sesi
    |--------------------------------------------------------------------------
    |
    | Opsi ini memungkinkan semua data sesi dienkripsi sebelum disimpan.
    | Enkripsi dilakukan otomatis oleh Laravel dan sesi tetap dipakai
    | seperti biasa.
    |
    */

    'encrypt' => env('SESSION_ENCRYPT', false),

    /*
    |--------------------------------------------------------------------------
    | Lokasi Berkas Sesi
    |--------------------------------------------------------------------------
    |
    | Saat memakai driver sesi "file", berkas sesi disimpan di disk.
    | Lokasi bawaan ditentukan di sini; Anda bebas menggantinya ke
    | lokasi lain tempat berkas tersebut disimpan.
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Koneksi Database Sesi
    |--------------------------------------------------------------------------
    |
    | Saat memakai driver sesi "database" atau "redis", Anda bisa menentukan
    | koneksi yang dipakai untuk mengelola sesi. Koneksi ini harus ada
    | pada daftar pengaturan koneksi database Anda.
    |
    */

    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Tabel Database Sesi
    |--------------------------------------------------------------------------
    |
    | Saat memakai driver sesi "database", Anda bisa menentukan tabel yang
    | dipakai untuk menyimpan sesi. Tentu, nilai bawaan sudah wajar;
    | Anda boleh menggantinya ke tabel lain bila perlu.
    |
    */

    'table' => env('SESSION_TABLE', 'sessions'),

    /*
    |--------------------------------------------------------------------------
    | Cache Store untuk Sesi
    |--------------------------------------------------------------------------
    |
    | Saat memakai backend sesi berbasis cache, Anda bisa menentukan store
    | cache yang dipakai untuk menyimpan data sesi di antara permintaan.
    | Nilainya harus cocok dengan store cache yang sudah didefinisikan.
    |
    | Berlaku untuk: "apc", "dynamodb", "memcached", "redis"
    |
    */

    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Undian Pembersihan Sesi (Lottery)
    |--------------------------------------------------------------------------
    |
    | Beberapa driver sesi harus membersihkan lokasi penyimpanannya secara
    | berkala untuk membuang sesi lama. Di sini diatur peluang kejadian
    | tersebut pada tiap permintaan. Bawaan: 2 dari 100.
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Nama Cookie Sesi
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat mengubah nama cookie sesi yang dibuat framework.
    | Biasanya nilai ini tidak perlu diubah karena tidak memberi
    | peningkatan keamanan yang berarti.
    |
    */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug(env('APP_NAME', 'laravel'), '_').'_session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Path Cookie Sesi
    |--------------------------------------------------------------------------
    |
    | Path cookie sesi menentukan path mana cookie dianggap tersedia.
    | Biasanya berupa path akar aplikasi, tetapi bisa diubah bila perlu.
    |
    */

    'path' => env('SESSION_PATH', '/'),

    /*
    |--------------------------------------------------------------------------
    | Domain Cookie Sesi
    |--------------------------------------------------------------------------
    |
    | Nilai ini menentukan domain dan subdomain tempat cookie sesi tersedia.
    | Bawaannya tersedia untuk domain akar dan seluruh subdomain. Biasanya
    | tidak perlu diubah.
    |
    */

    'domain' => env('SESSION_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Cookie Hanya untuk HTTPS
    |--------------------------------------------------------------------------
    |
    | Dengan mengaktifkan opsi ini, cookie sesi hanya dikirim kembali ke
    | server bila koneksi browser memakai HTTPS. Ini menjaga cookie
    | tidak terkirim saat tidak dapat diamankan.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | Hanya Akses HTTP
    |--------------------------------------------------------------------------
    |
    | Mengaktifkan opsi ini mencegah JavaScript mengakses nilai cookie
    | sehingga cookie hanya bisa diakses melalui protokol HTTP. Opsi
    | ini jarang sekali perlu dimatikan.
    |
    */

    'http_only' => env('SESSION_HTTP_ONLY', true),

    /*
    |--------------------------------------------------------------------------
    | Cookie Same-Site
    |--------------------------------------------------------------------------
    |
    | Opsi ini menentukan perilaku cookie saat terjadi permintaan lintas
    | situs (cross-site) dan dapat membantu mencegah serangan CSRF.
    | Bawaannya "lax" agar permintaan lintas situs tetap aman.
    |
    | Lihat: https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Set-Cookie#samesitesamesite-value
    |
    | Yang didukung: "lax", "strict", "none", null
    |
    */

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    /*
    |--------------------------------------------------------------------------
    | Cookie Partitioned
    |--------------------------------------------------------------------------
    |
    | Mengaktifkan opsi ini akan mengikat cookie ke situs tingkat atas
    | untuk konteks lintas situs. Cookie partitioned diterima browser
    | bila ditandai "secure" dan Same-Site bernilai "none".
    |
    */

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

];
