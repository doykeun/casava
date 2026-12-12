<?php

namespace App\Services;

use App\Models\DetailPenjualan;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\TransaksiKeuangan;
use App\Support\Statistik;
use Illuminate\Support\Facades\DB;

/**
 * Menyusun data untuk halaman Beranda (dashboard):
 * kartu ringkasan, grafik 12 bulan, produk terlaris, penjualan terbaru,
 * dan daftar stok yang menipis.
 */
class LayananBeranda
{
    public function bangun(): array
    {
        // Rentang tanggal bulan ini dan bulan lalu untuk perbandingan.
        $awalIni = now()->startOfMonth()->toDateString();
        $akhirIni = now()->endOfMonth()->toDateString();
        $bulanLalu = now()->subMonthNoOverflow();
        $awalLalu = $bulanLalu->copy()->startOfMonth()->toDateString();
        $akhirLalu = $bulanLalu->copy()->endOfMonth()->toDateString();

        // ---------- Kartu 1: Pendapatan ----------
        $pendapatanIni = $this->pendapatan($awalIni, $akhirIni);
        $pendapatanLalu = $this->pendapatan($awalLalu, $akhirLalu);

        // ---------- Kartu 2: Jumlah transaksi ----------
        $transaksiIni = Penjualan::whereBetween('tanggal', [$awalIni, $akhirIni])->count();
        $transaksiLalu = Penjualan::whereBetween('tanggal', [$awalLalu, $akhirLalu])->count();

        // ---------- Kartu 3: Produk terjual ----------
        $terjualIni = (float) DetailPenjualan::whereHas(
            'penjualan',
            fn ($q) => $q->whereBetween('tanggal', [$awalIni, $akhirIni])
        )->sum('jumlah');
        $terjualLalu = (float) DetailPenjualan::whereHas(
            'penjualan',
            fn ($q) => $q->whereBetween('tanggal', [$awalLalu, $akhirLalu])
        )->sum('jumlah');

        // ---------- Kartu 4: Total pelanggan ----------
        $pelangganIni = Pelanggan::count();
        $pelangganBaruLalu = Pelanggan::whereBetween('created_at', [
            $bulanLalu->copy()->startOfMonth(), $bulanLalu->copy()->endOfMonth(),
        ])->count();

        return [
            'kartu' => [
                [
                    'judul' => 'Pendapatan Bulan Ini',
                    'nilai' => round($pendapatanIni, 2),
                    'perubahan' => Statistik::perubahan($pendapatanIni, $pendapatanLalu),
                ],
                [
                    'judul' => 'Transaksi Bulan Ini',
                    'nilai' => $transaksiIni,
                    'perubahan' => Statistik::perubahan((float) $transaksiIni, (float) $transaksiLalu),
                ],
                [
                    'judul' => 'Produk Terjual',
                    'nilai' => round($terjualIni, 2),
                    'perubahan' => Statistik::perubahan($terjualIni, $terjualLalu),
                ],
                [
                    'judul' => 'Total Pelanggan',
                    'nilai' => $pelangganIni,
                    'perubahan' => Statistik::perubahan(
                        (float) $pelangganIni,
                        (float) max(0, $pelangganIni - $pelangganBaruLalu)
                    ),
                ],
            ],
            'grafik' => $this->grafikPendapatan(),
            'produk_terlaris' => $this->produkTerlaris(),
            'penjualan_terbaru' => $this->penjualanTerbaru(),
            'stok_menipis' => $this->stokMenipis(),
        ];
    }

    private function pendapatan(string $dari, string $sampai): float
    {
        return (float) TransaksiKeuangan::where('jenis', 'pemasukan')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->sum('jumlah');
    }

    /**
     * Data grafik: total pendapatan tiap bulan selama 12 bulan terakhir.
     */
    private function grafikPendapatan(): array
    {
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $bulan = now()->subMonthsNoOverflow($i);
            $total = (float) TransaksiKeuangan::where('jenis', 'pemasukan')
                ->whereBetween('tanggal', [
                    $bulan->copy()->startOfMonth()->toDateString(),
                    $bulan->copy()->endOfMonth()->toDateString(),
                ])
                ->sum('jumlah');

            $data[] = [
                'label' => $bulan->translatedFormat('M'),
                'nilai' => round($total, 2),
            ];
        }

        return $data;
    }

    /**
     * 5 produk paling banyak terjual.
     */
    private function produkTerlaris(): array
    {
        return DetailPenjualan::query()
            ->select(
                'produk_id',
                'nama_produk',
                DB::raw('SUM(jumlah) as total_terjual'),
                DB::raw('SUM(subtotal) as total_pendapatan')
            )
            ->whereNotNull('produk_id')
            ->groupBy('produk_id', 'nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get()
            ->map(fn ($baris) => [
                'produk_id' => $baris->produk_id,
                'nama' => $baris->nama_produk,
                'terjual' => round((float) $baris->total_terjual, 2),
                'pendapatan' => round((float) $baris->total_pendapatan, 2),
            ])
            ->all();
    }

    /**
     * 5 transaksi penjualan terbaru.
     */
    private function penjualanTerbaru(): array
    {
        return Penjualan::with('pelanggan:id,nama')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'nomor_nota' => $p->nomor_nota,
                'pelanggan' => $p->pelanggan?->nama ?? 'Pelanggan Umum',
                'total' => (float) $p->total,
                'status' => $p->status,
                'tanggal' => $p->tanggal?->toDateString(),
            ])
            ->all();
    }

    /**
     * 5 produk dengan stok menipis/habis.
     */
    private function stokMenipis(): array
    {
        return Produk::with('kategori:id,nama')
            ->stokMenipis()
            ->orderBy('stok_saat_ini')
            ->limit(5)
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'kode' => $p->kode,
                'stok_saat_ini' => (float) $p->stok_saat_ini,
                'stok_minimum' => (float) $p->stok_minimum,
                'status_stok' => $p->status_stok,
            ])
            ->all();
    }
}
