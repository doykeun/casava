<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PergerakanStokRequest;
use App\Http\Resources\PergerakanStokResource;
use App\Services\LayananStok;

/**
 * Mencatat pergerakan stok manual (barang masuk atau keluar).
 */
class PergerakanStokController extends Controller
{
    public function __construct(private LayananStok $stok)
    {
    }

    public function simpan(PergerakanStokRequest $request)
    {
        try {
            $pergerakan = $this->stok->catat($request->validated(), $request->user()->id);
        } catch (\RuntimeException $e) {
            // Misalnya stok tidak mencukupi untuk dikurangi.
            return $this->gagal($e->getMessage(), 422);
        }

        return $this->sukses(
            new PergerakanStokResource($pergerakan->load('produk', 'pengguna')),
            'Pergerakan stok berhasil dicatat.',
            201,
        );
    }
}
