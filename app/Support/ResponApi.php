<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Trait bantuan untuk membuat balasan API yang seragam.
 *
 * Semua balasan memakai bentuk berikut:
 *   { "success": bool, "message": string, "data": apa saja }
 * sehingga aplikasi Android cukup menulis satu cara membaca data.
 */
trait ResponApi
{
    /**
     * Balasan untuk permintaan yang berhasil.
     */
    protected function sukses(mixed $data = null, string $pesan = 'Berhasil', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $pesan,
            'data' => $data,
        ], $status);
    }

    /**
     * Balasan untuk permintaan yang gagal.
     */
    protected function gagal(string $pesan = 'Terjadi kesalahan', int $status = 400, mixed $errors = null): JsonResponse
    {
        $balasan = [
            'success' => false,
            'message' => $pesan,
        ];

        if ($errors !== null) {
            $balasan['errors'] = $errors;
        }

        return response()->json($balasan, $status);
    }

    /**
     * Balasan untuk data yang berbentuk halaman (pagination).
     *
     * @param  callable|null  $ubah  Fungsi untuk mengubah tiap baris data (misalnya lewat Resource).
     */
    protected function denganHalaman(
        LengthAwarePaginator $halaman,
        string $pesan = 'Berhasil',
        ?callable $ubah = null
    ): JsonResponse {
        // Bila ada fungsi pengubah, terapkan ke setiap baris tanpa menghilangkan info halaman.
        if ($ubah !== null) {
            $halaman->through($ubah);
        }

        return response()->json([
            'success' => true,
            'message' => $pesan,
            'data' => $halaman->items(),
            'meta' => [
                'halaman_saat_ini' => $halaman->currentPage(),
                'per_halaman' => $halaman->perPage(),
                'total' => $halaman->total(),
                'total_halaman' => $halaman->lastPage(),
            ],
        ]);
    }
}
