<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data pemasok yang dikirim ke aplikasi.
 */
class PemasokResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'nama_kontak' => $this->nama_kontak,
            'telepon' => $this->telepon,
            'email' => $this->email,
            'alamat' => $this->alamat,
            'catatan' => $this->catatan,
            // Inisial dipakai untuk avatar huruf di aplikasi.
            'inisial' => $this->inisial,
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
