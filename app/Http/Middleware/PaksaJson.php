<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memaksa setiap permintaan API agar menerima balasan berformat JSON.
 *
 * Mengapa perlu? Tanpa ini, saat terjadi error Laravel bisa membalas halaman HTML,
 * sehingga aplikasi Android gagal membaca pesannya. Dengan memaksa header
 * "Accept: application/json", semua error akan berbentuk JSON yang bisa dibaca aplikasi.
 */
class PaksaJson
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}
