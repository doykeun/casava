<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfilUsahaRequest;
use App\Http\Requests\UnggahLogoRequest;
use App\Http\Resources\ProfilUsahaResource;
use App\Models\ProfilUsaha;

/**
 * Mengurus profil usaha (identitas pabrik) yang dipakai di laporan dan nota.
 */
class ProfilUsahaController extends Controller
{
    /**
     * Menampilkan profil usaha yang aktif.
     */
    public function tampil()
    {
        return $this->sukses(
            new ProfilUsahaResource(ProfilUsaha::saatIni()),
            'Profil usaha berhasil diambil.',
        );
    }

    /**
     * Mengubah profil usaha.
     */
    public function ubah(ProfilUsahaRequest $request)
    {
        $profil = ProfilUsaha::saatIni();
        $profil->update($request->validated());

        return $this->sukses(
            new ProfilUsahaResource($profil),
            'Profil usaha berhasil diperbarui.',
        );
    }

    /**
     * Mengunggah logo usaha (disimpan di folder penyimpanan publik).
     */
    public function unggahLogo(UnggahLogoRequest $request)
    {
        $profil = ProfilUsaha::saatIni();

        // Simpan berkas ke folder "logo" dan catat lokasinya di database.
        $lokasi = $request->file('logo')->store('logo', 'public');
        $profil->update(['logo' => $lokasi]);

        return $this->sukses(
            new ProfilUsahaResource($profil),
            'Logo usaha berhasil diunggah.',
        );
    }
}
