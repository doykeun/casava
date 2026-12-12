<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data pembelian bahan baku yang dikirim ke aplikasi.
 */
class PembelianResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pemasok_id' => $this->pemasok_id,
            'nama_pemasok' => $this->whenLoaded('pemasok', fn () => $this->pemasok?->nama ?? 'Tanpa Pemasok'),
            'pemasok' => new PemasokResource($this->whenLoaded('pemasok')),
            'nomor_faktur' => $this->nomor_faktur,
            'tanggal' => $this->tanggal?->toDateString(),
            'nama_bahan' => $this->nama_bahan,
            'jumlah' => (float) $this->jumlah,
            'satuan' => $this->satuan,
            'harga_satuan' => (float) $this->harga_satuan,
            'total' => (float) $this->total,
            'catatan' => $this->catatan,
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
