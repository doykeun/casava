<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProdukRequest;
use App\Http\Resources\KategoriResource;
use App\Http\Resources\PergerakanStokResource;
use App\Http\Resources\ProdukResource;
use App\Models\Kategori;
use App\Models\Produk;
use App\Services\LayananStok;
use Illuminate\Http\Request;

/**
 * Mengurus data produk, kategori, dan riwayat stoknya.
 */
class ProdukController extends Controller
{
    public function __construct(private LayananStok $stok)
    {
    }

    /**
     * Daftar produk dengan pencarian, filter, dan pengaturan halaman.
     */
    public function index(Request $request)
    {
        $kueri = Produk::query()->with('kategori');

        // Pencarian berdasarkan nama atau kode produk.
        if ($kata = $request->query('cari')) {
            $kueri->cari($kata);
        }

        if ($request->filled('kategori_id')) {
            $kueri->where('kategori_id', $request->query('kategori_id'));
        }

        // Filter status stok: habis / menipis / aman.
        match ($request->query('status')) {
            'habis' => $kueri->where('stok_saat_ini', '<=', 0),
            'menipis' => $kueri->stokMenipis()->where('stok_saat_ini', '>', 0),
            'aman' => $kueri->whereColumn('stok_saat_ini', '>', 'stok_minimum'),
            default => null,
        };

        if ($request->filled('aktif')) {
            $kueri->where('aktif', $request->boolean('aktif'));
        }

        $kueri->orderBy('nama');
        $perHalaman = (int) $request->query('per_halaman', 15);

        return $this->denganHalaman(
            $kueri->paginate($perHalaman),
            'Daftar produk berhasil diambil.',
            fn ($produk) => (new ProdukResource($produk))->resolve(),
        );
    }

    /**
     * Menambah produk baru. Bila ada stok awal, otomatis dicatat sebagai
     * pergerakan stok "masuk" agar riwayatnya rapi.
     */
    public function simpan(ProdukRequest $request)
    {
        $data = $request->validated();
        $stokAwal = (float) ($data['stok_saat_ini'] ?? 0);

        // Stok awal tidak diisi langsung, tetapi lewat LayananStok di bawah.
        $data['stok_saat_ini'] = 0;
        $data['aktif'] = $data['aktif'] ?? true;

        $produk = Produk::create($data);

        if ($stokAwal > 0) {
            $this->stok->terapkan(
                produk: $produk,
                jenis: 'masuk',
                jumlah: $stokAwal,
                keterangan: 'Stok awal produk',
                referensi: null,
                penggunaId: $request->user()->id,
            );
        }

        return $this->sukses(
            new ProdukResource($produk->fresh('kategori')),
            'Produk berhasil ditambahkan.',
            201,
        );
    }

    /**
     * Detail satu produk.
     */
    public function tampil(Produk $produk)
    {
        return $this->sukses(
            new ProdukResource($produk->load('kategori')),
            'Detail produk berhasil diambil.',
        );
    }

    /**
     * Mengubah produk. Perubahan stok (bila ada) tetap dicatat sebagai
     * pergerakan stok supaya riwayat tidak terlewat.
     */
    public function ubah(ProdukRequest $request, Produk $produk)
    {
        $data = $request->validated();
        $stokBaru = array_key_exists('stok_saat_ini', $data) ? (float) $data['stok_saat_ini'] : null;
        unset($data['stok_saat_ini']);

        $produk->update($data);

        if ($stokBaru !== null && $stokBaru !== (float) $produk->stok_saat_ini) {
            $selisih = $stokBaru - (float) $produk->stok_saat_ini;

            $this->stok->terapkan(
                produk: $produk,
                jenis: $selisih > 0 ? 'masuk' : 'keluar',
                jumlah: abs($selisih),
                keterangan: 'Penyesuaian stok dari perubahan produk',
                referensi: null,
                penggunaId: $request->user()->id,
            );
        }

        return $this->sukses(
            new ProdukResource($produk->fresh('kategori')),
            'Produk berhasil diperbarui.',
        );
    }

    /**
     * Menghapus produk (soft delete: data tetap tersimpan untuk riwayat).
     */
    public function hapus(Produk $produk)
    {
        $produk->delete();

        return $this->sukses(null, 'Produk berhasil dihapus.');
    }

    /**
     * Daftar kategori beserta jumlah produknya (dipakai formulir produk).
     */
    public function kategori()
    {
        $daftar = Kategori::withCount('produk')->orderBy('nama')->get();

        return $this->sukses(
            KategoriResource::collection($daftar),
            'Daftar kategori berhasil diambil.',
        );
    }

    /**
     * Riwayat pergerakan stok sebuah produk.
     */
    public function riwayatStok(Produk $produk)
    {
        return $this->sukses(
            PergerakanStokResource::collection($this->stok->riwayat($produk)),
            'Riwayat stok berhasil diambil.',
        );
    }
}
