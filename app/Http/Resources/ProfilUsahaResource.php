<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bentuk data profil usaha yang dikirim ke aplikasi.
 */
class ProfilUsahaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_usaha' => $this->nama_usaha,
            'nama_pemilik' => $this->nama_pemilik,
            'alamat' => $this->alamat,
            'telepon' => $this->telepon,
            'email' => $this->email,
            'npwp' => $this->npwp,
            'logo' => $this->logo,
            // Alamat gambar lengkap yang bisa langsung dibuka aplikasi.
            'logo_url' => $this->logo
                ? (str_starts_with($this->logo, 'http') ? $this->logo : asset('storage/'.$this->logo))
                : null,
            'catatan_nota' => $this->catatan_nota,
        ];
    }
}
