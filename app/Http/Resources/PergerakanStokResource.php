<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data pergerakan stok yang dikirim ke aplikasi.
 */
class PergerakanStokResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'produk_id' => $this->produk_id,
            'nama_produk' => $this->whenLoaded('produk', fn () => $this->produk?->nama),
            'jenis' => $this->jenis,
            'jumlah' => (float) $this->jumlah,
            'stok_sebelum' => (float) $this->stok_sebelum,
            'stok_sesudah' => (float) $this->stok_sesudah,
            'keterangan' => $this->keterangan,
            'tanggal' => $this->tanggal?->toDateString(),
            // Nama pengguna yang melakukan perubahan.
            'pengguna' => $this->whenLoaded('pengguna', fn () => $this->pengguna?->nama),
        ];
    }
}
