<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PemasokRequest;
use App\Http\Resources\PemasokResource;
use App\Models\Pemasok;
use Illuminate\Http\Request;

/**
 * Mengurus data pemasok (penyedia bahan baku).
 */
class PemasokController extends Controller
{
    /**
     * Daftar pemasok dengan pencarian dan pengaturan halaman.
     */
    public function index(Request $request)
    {
        $kueri = Pemasok::query()->cari($request->query('cari'))->orderBy('nama');
        $perHalaman = (int) $request->query('per_halaman', 15);

        return $this->denganHalaman(
            $kueri->paginate($perHalaman),
            'Daftar pemasok berhasil diambil.',
            fn ($pemasok) => (new PemasokResource($pemasok))->resolve(),
        );
    }

    public function simpan(PemasokRequest $request)
    {
        $pemasok = Pemasok::create($request->validated());

        return $this->sukses(
            new PemasokResource($pemasok),
            'Pemasok berhasil ditambahkan.',
            201,
        );
    }

    public function tampil(Pemasok $pemasok)
    {
        return $this->sukses(new PemasokResource($pemasok), 'Detail pemasok berhasil diambil.');
    }

    public function ubah(PemasokRequest $request, Pemasok $pemasok)
    {
        $pemasok->update($request->validated());

        return $this->sukses(new PemasokResource($pemasok), 'Pemasok berhasil diperbarui.');
    }

    public function hapus(Pemasok $pemasok)
    {
        $pemasok->delete();

        return $this->sukses(null, 'Pemasok berhasil dihapus.');
    }
}
