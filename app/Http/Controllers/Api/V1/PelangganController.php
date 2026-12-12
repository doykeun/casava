<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PelangganRequest;
use App\Http\Resources\PelangganResource;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

/**
 * Mengurus data pelanggan (pembeli).
 */
class PelangganController extends Controller
{
    /**
     * Daftar pelanggan dengan pencarian dan pengaturan halaman.
     */
    public function index(Request $request)
    {
        $kueri = Pelanggan::query()
            ->withCount('penjualan')
            ->cari($request->query('cari'))
            ->orderBy('nama');

        $perHalaman = (int) $request->query('per_halaman', 15);

        return $this->denganHalaman(
            $kueri->paginate($perHalaman),
            'Daftar pelanggan berhasil diambil.',
            fn ($pelanggan) => (new PelangganResource($pelanggan))->resolve(),
        );
    }

    public function simpan(PelangganRequest $request)
    {
        $data = $request->validated();
        $data['jenis'] = $data['jenis'] ?? 'umum';

        $pelanggan = Pelanggan::create($data);

        return $this->sukses(
            new PelangganResource($pelanggan),
            'Pelanggan berhasil ditambahkan.',
            201,
        );
    }

    public function tampil(Pelanggan $pelanggan)
    {
        return $this->sukses(
            new PelangganResource($pelanggan->loadCount('penjualan')),
            'Detail pelanggan berhasil diambil.',
        );
    }

    public function ubah(PelangganRequest $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($request->validated());

        return $this->sukses(new PelangganResource($pelanggan), 'Pelanggan berhasil diperbarui.');
    }

    public function hapus(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return $this->sukses(null, 'Pelanggan berhasil dihapus.');
    }
}
