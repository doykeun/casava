<?php

namespace App\Services;

use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\TransaksiKeuangan;
use App\Support\Statistik;
use Illuminate\Support\Facades\DB;

/**
 * Mengurus pencatatan keuangan (pemasukan & pengeluaran)
 * serta perhitungan ringkasan dan laporan laba rugi.
 */
class LayananKeuangan
{
    // Kategori pengeluaran yang dianggap bagian dari Harga Pokok Penjualan (HPP).
    public const KATEGORI_HPP = ['Bahan Baku', 'Kemasan', 'Produksi'];

    // Kategori pengeluaran operasional (di luar HPP).
    public const KATEGORI_OPERASIONAL = [
        'Gaji', 'Listrik & Air', 'Transportasi', 'Pemasaran', 'Sewa', 'Lain-lain',
    ];

    /**
     * Mencatat transaksi keuangan manual (dari pengguna).
     */
    public function catatManual(array $data, int $penggunaId): TransaksiKeuangan
    {
        return TransaksiKeuangan::create([
            'jenis' => $data['jenis'],
            'kategori' => $data['kategori'],
            'jumlah' => (float) $data['jumlah'],
            'tanggal' => $data['tanggal'] ?? now()->toDateString(),
            'keterangan' => $data['keterangan'] ?? null,
            'pengguna_id' => $penggunaId,
        ]);
    }

    /**
     * Mencatat pemasukan otomatis dari sebuah penjualan (termasuk cicilan).
     */
    public function catatPemasukanPenjualan(Penjualan $penjualan, float $jumlah, int $penggunaId): TransaksiKeuangan
    {
        return TransaksiKeuangan::create([
            'jenis' => 'pemasukan',
            'kategori' => 'Penjualan',
            'jumlah' => $jumlah,
            'tanggal' => $penjualan->tanggal?->toDateString() ?? now()->toDateString(),
            'keterangan' => 'Pembayaran nota '.$penjualan->nomor_nota,
            'referensi_type' => Penjualan::class,
            'referensi_id' => $penjualan->id,
            'pengguna_id' => $penggunaId,
        ]);
    }

    /**
     * Mencatat pengeluaran otomatis dari sebuah pembelian bahan baku.
     */
    public function catatPengeluaranPembelian(Pembelian $pembelian, int $penggunaId): TransaksiKeuangan
    {
        return TransaksiKeuangan::create([
            'jenis' => 'pengeluaran',
            'kategori' => $this->kategoriUntukBahan($pembelian->nama_bahan),
            'jumlah' => (float) $pembelian->total,
            'tanggal' => $pembelian->tanggal?->toDateString() ?? now()->toDateString(),
            'keterangan' => 'Pembelian '.$pembelian->nama_bahan.' '.(float) $pembelian->jumlah.' '.$pembelian->satuan,
            'referensi_type' => Pembelian::class,
            'referensi_id' => $pembelian->id,
            'pengguna_id' => $penggunaId,
        ]);
    }

    /**
     * Menebak kategori pengeluaran berdasarkan nama bahan yang dibeli.
     */
    public function kategoriUntukBahan(string $namaBahan): string
    {
        $bahan = strtolower($namaBahan);

        return match (true) {
            str_contains($bahan, 'kemasan'),
            str_contains($bahan, 'plastik'),
            str_contains($bahan, 'kardus') => 'Kemasan',

            str_contains($bahan, 'gaji'),
            str_contains($bahan, 'upah') => 'Gaji',

            str_contains($bahan, 'listrik'),
            str_contains($bahan, 'air'),
            str_contains($bahan, 'gas') => 'Listrik & Air',

            str_contains($bahan, 'transport'),
            str_contains($bahan, 'bensin') => 'Transportasi',

            default => 'Bahan Baku',
        };
    }

    /**
     * Ringkasan keuangan pada rentang tanggal tertentu.
     */
    public function ringkasan(?string $dari = null, ?string $sampai = null): array
    {
        $pemasukan = (float) TransaksiKeuangan::query()
            ->where('jenis', 'pemasukan')
            ->periode($dari, $sampai)
            ->sum('jumlah');

        $pengeluaran = (float) TransaksiKeuangan::query()
            ->where('jenis', 'pengeluaran')
            ->periode($dari, $sampai)
            ->sum('jumlah');

        return [
            'total_pemasukan' => round($pemasukan, 2),
            'total_pengeluaran' => round($pengeluaran, 2),
            'saldo' => round($pemasukan - $pengeluaran, 2),
            'rincian_pemasukan' => $this->rincianKategori($dari, $sampai, 'pemasukan'),
            'rincian_pengeluaran' => $this->rincianKategori($dari, $sampai, 'pengeluaran'),
        ];
    }

    /**
     * Menghitung laporan laba rugi sederhana:
     * laba kotor = pendapatan - harga pokok, laba bersih = laba kotor - operasional.
     */
    public function labaRugi(?string $dari = null, ?string $sampai = null): array
    {
        $pendapatan = (float) TransaksiKeuangan::query()
            ->where('jenis', 'pemasukan')
            ->periode($dari, $sampai)
            ->sum('jumlah');

        $hargaPokok = (float) TransaksiKeuangan::query()
            ->where('jenis', 'pengeluaran')
            ->whereIn('kategori', self::KATEGORI_HPP)
            ->periode($dari, $sampai)
            ->sum('jumlah');

        $operasional = (float) TransaksiKeuangan::query()
            ->where('jenis', 'pengeluaran')
            ->whereNotIn('kategori', self::KATEGORI_HPP)
            ->periode($dari, $sampai)
            ->sum('jumlah');

        $labaKotor = $pendapatan - $hargaPokok;
        $labaBersih = $labaKotor - $operasional;

        return [
            'pendapatan' => round($pendapatan, 2),
            'harga_pokok' => round($hargaPokok, 2),
            'laba_kotor' => round($labaKotor, 2),
            'pengeluaran_operasional' => round($operasional, 2),
            'laba_bersih' => round($labaBersih, 2),
            'margin' => Statistik::margin($labaBersih, $pendapatan),
        ];
    }

    /**
     * Merinci total per kategori untuk jenis tertentu (pemasukan/pengeluaran).
     */
    public function rincianKategori(?string $dari, ?string $sampai, string $jenis): array
    {
        return TransaksiKeuangan::query()
            ->select('kategori', DB::raw('SUM(jumlah) as total'))
            ->where('jenis', $jenis)
            ->periode($dari, $sampai)
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($baris) => [
                'kategori' => $baris->kategori,
                'total' => round((float) $baris->total, 2),
            ])
            ->all();
    }
}
