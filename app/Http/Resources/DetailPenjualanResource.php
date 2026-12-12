<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data satu baris barang di dalam nota penjualan.
 */
class DetailPenjualanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'produk_id' => $this->produk_id,
            'nama_produk' => $this->nama_produk,
            'harga_satuan' => (float) $this->harga_satuan,
            'jumlah' => (float) $this->jumlah,
            'subtotal' => (float) $this->subtotal,
        ];
    }
}
