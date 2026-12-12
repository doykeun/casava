<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data pelanggan yang dikirim ke aplikasi.
 */
class PelangganResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'jenis' => $this->jenis,
            'telepon' => $this->telepon,
            'email' => $this->email,
            'alamat' => $this->alamat,
            'catatan' => $this->catatan,
            // Inisial dipakai untuk avatar huruf di aplikasi.
            'inisial' => $this->inisial,
            // Nilai tambahan berikut hanya muncul pada laporan tertentu.
            'total_belanja' => $this->when(isset($this->total_belanja), fn () => (float) $this->total_belanja),
            'jumlah_transaksi' => $this->whenCounted('penjualan'),
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
