<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data produk yang dikirim ke aplikasi.
 */
class ProdukResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode' => $this->kode,
            'nama' => $this->nama,
            'kategori_id' => $this->kategori_id,
            // Data kategori hanya disertakan bila sebelumnya dimuat (with('kategori')).
            'kategori' => new KategoriResource($this->whenLoaded('kategori')),
            'satuan' => $this->satuan,
            'harga_modal' => (float) $this->harga_modal,
            'harga_jual' => (float) $this->harga_jual,
            'stok_saat_ini' => (float) $this->stok_saat_ini,
            'stok_minimum' => (float) $this->stok_minimum,
            // Tiga nilai berikut dihitung otomatis oleh model Produk.
            'status_stok' => $this->status_stok,
            'nilai_stok' => (float) $this->nilai_stok,
            'gambar' => $this->gambar,
            'gambar_url' => $this->gambar_url,
            'aktif' => (bool) $this->aktif,
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
