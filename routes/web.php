<?php

use Illuminate\Support\Facades\Route;

// Halaman uji sederhana untuk memastikan backend sudah hidup.
Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Backend CASAVA aktif.',
        'data' => [
            'aplikasi' => 'CASAVA - Sistem Manajemen Usaha Pabrik Singkong',
            'waktu' => now()->toIso8601String(),
        ],
    ]);
});
