<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\KeuanganRequest;
use App\Http\Resources\KeuanganResource;
use App\Models\TransaksiKeuangan;
use App\Services\LayananKeuangan;
use Illuminate\Http\Request;

/**
 * Mengurus pencatatan keuangan (pemasukan/pengeluaran),
 * ringkasan, dan laporan laba rugi.
 */
class KeuanganController extends Controller
{
    public function __construct(private LayananKeuangan $layanan)
    {
    }

    /**
     * Daftar transaksi keuangan dengan filter jenis, kategori, dan tanggal.
     */
    public function index(Request $request)
    {
        $kueri = TransaksiKeuangan::query()->with('pengguna');

        if ($request->filled('jenis')) {
            $kueri->where('jenis', $request->query('jenis'));
        }

        if ($request->filled('kategori')) {
            $kueri->where('kategori', $request->query('kategori'));
        }

        $kueri->periode($request->query('dari'), $request->query('sampai'));
        $kueri->orderByDesc('tanggal')->orderByDesc('id');
        $perHalaman = (int) $request->query('per_halaman', 20);

        return $this->denganHalaman(
            $kueri->paginate($perHalaman),
            'Daftar transaksi keuangan berhasil diambil.',
            fn ($transaksi) => (new KeuanganResource($transaksi))->resolve(),
        );
    }

    /**
     * Mencatat transaksi keuangan manual.
     */
    public function simpan(KeuanganRequest $request)
    {
        $transaksi = $this->layanan->catatManual($request->validated(), $request->user()->id);

        return $this->sukses(
            new KeuanganResource($transaksi),
            'Transaksi keuangan berhasil dicatat.',
            201,
        );
    }

    /**
     * Ringkasan pemasukan, pengeluaran, dan saldo.
     */
    public function ringkasan(Request $request)
    {
        return $this->sukses(
            $this->layanan->ringkasan($request->query('dari'), $request->query('sampai')),
            'Ringkasan keuangan berhasil diambil.',
        );
    }

    /**
     * Laporan laba rugi sederhana.
     */
    public function labaRugi(Request $request)
    {
        return $this->sukses(
            $this->layanan->labaRugi($request->query('dari'), $request->query('sampai')),
            'Laporan laba rugi berhasil dihitung.',
        );
    }
}
