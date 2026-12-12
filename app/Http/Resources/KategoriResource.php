<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data kategori yang dikirim ke aplikasi.
 */
class KategoriResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'deskripsi' => $this->deskripsi,
            // Jumlah produk ikut dikirim bila sebelumnya dihitung (withCount).
            'jumlah_produk' => $this->whenCounted('produk'),
        ];
    }
}
