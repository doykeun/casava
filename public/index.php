<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

// Tandai waktu mulai aplikasi (dipakai untuk mengukur lama proses berjalan).
define('LARAVEL_START', microtime(true));

// Periksa apakah aplikasi sedang dalam mode maintenance (perbaikan).
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Daftarkan autoloader Composer agar semua kelas dimuat otomatis.
require __DIR__.'/../vendor/autoload.php';

// Nyalakan Laravel lalu tangani permintaan (request) yang masuk.
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
