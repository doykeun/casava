<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data transaksi keuangan yang dikirim ke aplikasi.
 */
class KeuanganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'jenis' => $this->jenis,
            'kategori' => $this->kategori,
            'jumlah' => (float) $this->jumlah,
            'tanggal' => $this->tanggal?->toDateString(),
            'keterangan' => $this->keterangan,
            'petugas' => $this->whenLoaded('pengguna', fn () => $this->pengguna?->nama),
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
