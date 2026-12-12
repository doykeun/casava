<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data nota penjualan (kepala + rincian barang) yang dikirim ke aplikasi.
 */
class PenjualanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor_nota' => $this->nomor_nota,
            'pelanggan_id' => $this->pelanggan_id,
            // Bila pelanggan kosong, nota dianggap untuk pelanggan umum.
            'nama_pelanggan' => $this->whenLoaded('pelanggan', fn () => $this->pelanggan?->nama ?? 'Pelanggan Umum'),
            'pelanggan' => new PelangganResource($this->whenLoaded('pelanggan')),
            'tanggal' => $this->tanggal?->toDateString(),
            'metode_pembayaran' => $this->metode_pembayaran,
            'status' => $this->status,
            'subtotal' => (float) $this->subtotal,
            'diskon' => (float) $this->diskon,
            'total' => (float) $this->total,
            'jumlah_dibayar' => (float) $this->jumlah_dibayar,
            'sisa_tagihan' => (float) $this->sisa_tagihan,
            'jatuh_tempo' => $this->jatuh_tempo?->toDateString(),
            'catatan' => $this->catatan,
            'petugas' => $this->whenLoaded('pengguna', fn () => $this->pengguna?->nama),
            // Daftar barang hanya disertakan bila sebelumnya dimuat.
            'detail' => DetailPenjualanResource::collection($this->whenLoaded('detail')),
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
