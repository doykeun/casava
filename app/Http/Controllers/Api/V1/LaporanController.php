<?php

namespace App\Http\Controllers\Api\V1;

use App\Exports\EksporLaporan;
use App\Http\Controllers\Controller;
use App\Models\ProfilUsaha;
use App\Services\LayananLaporan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Menyajikan laporan (penjualan, pengeluaran, laba rugi, stok)
 * serta menyediakan berkas ekspor Excel dan PDF.
 */
class LaporanController extends Controller
{
    public function __construct(private LayananLaporan $layanan)
    {
    }

    /**
     * Menampilkan isi laporan dalam bentuk JSON.
     * Contoh alamat: GET /api/v1/laporan/penjualan?dari=...&sampai=...
     */
    public function tampil(Request $request, string $jenis)
    {
        try {
            $data = $this->layanan->bangun($jenis, $request->query('dari'), $request->query('sampai'));
        } catch (\RuntimeException $e) {
            return $this->gagal($e->getMessage(), 404);
        }

        return $this->sukses($data, 'Laporan berhasil dibuat.');
    }

    /**
     * Mengunduh laporan sebagai berkas Excel atau PDF.
     * Contoh alamat: GET /api/v1/laporan/stok/ekspor?format=excel
     */
    public function ekspor(Request $request, string $jenis)
    {
        try {
            $data = $this->layanan->dataEkspor($jenis, $request->query('dari'), $request->query('sampai'));
        } catch (\RuntimeException $e) {
            return $this->gagal($e->getMessage(), 404);
        }

        $namaFile = 'laporan-'.$jenis.'-'.now()->format('Ymd');

        // Bila diminta Excel, kembalikan berkas .xlsx.
        if ($request->query('format') === 'excel') {
            return Excel::download(new EksporLaporan($data), $namaFile.'.xlsx');
        }

        // Bawaan: berkas PDF.
        $pdf = Pdf::loadView('laporan.pdf', [
            'data' => $data,
            'profil' => ProfilUsaha::saatIni(),
            'dari' => $request->query('dari'),
            'sampai' => $request->query('sampai'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($namaFile.'.pdf');
    }
}
