<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\BayarPenjualanRequest;
use App\Http\Requests\PenjualanRequest;
use App\Http\Resources\PenjualanResource;
use App\Models\Penjualan;
use App\Models\ProfilUsaha;
use App\Services\LayananPenjualan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * Mengurus transaksi penjualan: daftar, simpan, bayar, dan cetak nota.
 */
class PenjualanController extends Controller
{
    public function __construct(private LayananPenjualan $layanan)
    {
    }

    /**
     * Daftar penjualan dengan filter tanggal dan status.
     */
    public function index(Request $request)
    {
        $kueri = Penjualan::query()->with('pelanggan');

        $kueri->filter(
            $request->query('dari'),
            $request->query('sampai'),
            $request->query('status'),
        );

        if ($request->filled('pelanggan_id')) {
            $kueri->where('pelanggan_id', $request->query('pelanggan_id'));
        }

        $kueri->orderByDesc('tanggal')->orderByDesc('id');
        $perHalaman = (int) $request->query('per_halaman', 15);

        return $this->denganHalaman(
            $kueri->paginate($perHalaman),
            'Daftar penjualan berhasil diambil.',
            fn ($penjualan) => (new PenjualanResource($penjualan))->resolve(),
        );
    }

    /**
     * Menyimpan penjualan baru (membuat nota, mengurangi stok, mencatat pemasukan).
     */
    public function simpan(PenjualanRequest $request)
    {
        try {
            $penjualan = $this->layanan->simpan($request->validated(), $request->user()->id);
        } catch (\RuntimeException $e) {
            // Misalnya stok salah satu barang tidak mencukupi.
            return $this->gagal($e->getMessage(), 422);
        }

        return $this->sukses(
            new PenjualanResource($penjualan),
            'Penjualan berhasil disimpan.',
            201,
        );
    }

    /**
     * Detail satu nota penjualan.
     */
    public function tampil(Penjualan $penjualan)
    {
        $penjualan->load(['pelanggan', 'detail', 'pengguna']);

        return $this->sukses(
            new PenjualanResource($penjualan),
            'Detail penjualan berhasil diambil.',
        );
    }

    /**
     * Pembayaran / cicilan untuk nota tempo.
     */
    public function bayar(BayarPenjualanRequest $request, Penjualan $penjualan)
    {
        try {
            $penjualan = $this->layanan->bayar(
                $penjualan,
                (float) $request->validated()['jumlah'],
                $request->user()->id,
            );
        } catch (\RuntimeException $e) {
            return $this->gagal($e->getMessage(), 422);
        }

        return $this->sukses(
            new PenjualanResource($penjualan),
            'Pembayaran berhasil dicatat.',
        );
    }

    /**
     * Menghasilkan berkas nota dalam bentuk PDF.
     */
    public function nota(Penjualan $penjualan)
    {
        $penjualan->load(['pelanggan', 'detail', 'pengguna']);

        $pdf = Pdf::loadView('nota.pdf', [
            'penjualan' => $penjualan,
            'profil' => ProfilUsaha::saatIni(),
        ])->setPaper('a5');

        return $pdf->download('nota-'.$penjualan->nomor_nota.'.pdf');
    }
}
