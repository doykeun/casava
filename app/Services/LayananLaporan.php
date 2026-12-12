<?php

namespace App\Services;

use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\TransaksiKeuangan;
use Illuminate\Support\Facades\DB;

/**
 * Menyusun data untuk menu Laporan:
 * laporan penjualan, pengeluaran, laba rugi, dan stok,
 * termasuk data yang dipakai saat ekspor ke Excel/PDF.
 */
class LayananLaporan
{
    public function __construct(private LayananKeuangan $keuangan)
    {
    }

    /**
     * Menentukan laporan mana yang diminta.
     */
    public function bangun(string $jenis, ?string $dari, ?string $sampai): array
    {
        return match ($jenis) {
            'penjualan' => $this->laporanPenjualan($dari, $sampai),
            'pengeluaran' => $this->laporanPengeluaran($dari, $sampai),
            'laba-rugi' => $this->laporanLabaRugi($dari, $sampai),
            'stok' => $this->laporanStok(),
            default => throw new \RuntimeException('Jenis laporan tidak dikenal.'),
        };
    }

    public function laporanPenjualan(?string $dari, ?string $sampai): array
    {
        $daftar = Penjualan::with('pelanggan:id,nama')
            ->filter($dari, $sampai, null)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $totalPenjualan = (float) $daftar->sum('total');
        $totalLunas = (float) $daftar->where('status', 'lunas')->sum('total');
        $totalPiutang = (float) $daftar->sum('sisa_tagihan');

        return [
            'ringkasan' => [
                'jumlah_transaksi' => $daftar->count(),
                'total_penjualan' => round($totalPenjualan, 2),
                'total_lunas' => round($totalLunas, 2),
                'total_piutang' => round($totalPiutang, 2),
            ],
            'daftar' => $daftar->map(fn ($p) => [
                'id' => $p->id,
                'nomor_nota' => $p->nomor_nota,
                'tanggal' => $p->tanggal?->toDateString(),
                'pelanggan' => $p->pelanggan?->nama ?? 'Pelanggan Umum',
                'metode_pembayaran' => $p->metode_pembayaran,
                'status' => $p->status,
                'total' => (float) $p->total,
                'sisa_tagihan' => (float) $p->sisa_tagihan,
            ])->all(),
        ];
    }

    public function laporanPengeluaran(?string $dari, ?string $sampai): array
    {
        $daftar = TransaksiKeuangan::where('jenis', 'pengeluaran')
            ->periode($dari, $sampai)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $total = (float) $daftar->sum('jumlah');

        return [
            'ringkasan' => [
                'jumlah_transaksi' => $daftar->count(),
                'total_pengeluaran' => round($total, 2),
                'rincian_kategori' => $this->keuangan->rincianKategori($dari, $sampai, 'pengeluaran'),
            ],
            'daftar' => $daftar->map(fn ($t) => [
                'id' => $t->id,
                'tanggal' => $t->tanggal?->toDateString(),
                'kategori' => $t->kategori,
                'jumlah' => (float) $t->jumlah,
                'keterangan' => $t->keterangan,
            ])->all(),
        ];
    }

    public function laporanLabaRugi(?string $dari, ?string $sampai): array
    {
        return [
            'ringkasan' => $this->keuangan->labaRugi($dari, $sampai),
            'rincian_pemasukan' => $this->keuangan->rincianKategori($dari, $sampai, 'pemasukan'),
            'rincian_pengeluaran' => $this->keuangan->rincianKategori($dari, $sampai, 'pengeluaran'),
        ];
    }

    public function laporanStok(): array
    {
        $daftar = Produk::with('kategori:id,nama')
            ->orderBy('nama')
            ->get();

        $totalNilai = (float) $daftar->sum(fn ($p) => $p->nilai_stok);

        return [
            'ringkasan' => [
                'jumlah_produk' => $daftar->count(),
                'total_nilai_stok' => round($totalNilai, 2),
                'jumlah_habis' => $daftar->where('status_stok', 'habis')->count(),
                'jumlah_menipis' => $daftar->where('status_stok', 'menipis')->count(),
            ],
            'daftar' => $daftar->map(fn ($p) => [
                'id' => $p->id,
                'kode' => $p->kode,
                'nama' => $p->nama,
                'kategori' => $p->kategori?->nama ?? '-',
                'satuan' => $p->satuan,
                'stok_saat_ini' => (float) $p->stok_saat_ini,
                'stok_minimum' => (float) $p->stok_minimum,
                'harga_modal' => (float) $p->harga_modal,
                'harga_jual' => (float) $p->harga_jual,
                'nilai_stok' => (float) $p->nilai_stok,
                'status_stok' => $p->status_stok,
            ])->all(),
        ];
    }

    /**
     * Ringkasan per pelanggan (untuk laporan penjualan per pelanggan).
     */
    public function ringkasanPelanggan(?string $dari, ?string $sampai): array
    {
        return Pelanggan::query()
            ->withSum(['penjualan as total_belanja' => function ($q) use ($dari, $sampai) {
                $q->when($dari, fn ($x) => $x->whereDate('tanggal', '>=', $dari))
                    ->when($sampai, fn ($x) => $x->whereDate('tanggal', '<=', $sampai));
            }], 'total')
            ->orderByDesc('total_belanja')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'jenis' => $p->jenis,
                'telepon' => $p->telepon,
                'total_belanja' => round((float) ($p->total_belanja ?? 0), 2),
            ])
            ->all();
    }

    /**
     * Menyiapkan data berbentuk tabel untuk diekspor ke Excel atau PDF.
     *
     * @return array{judul: string, header: array, baris: array}
     */
    public function dataEkspor(string $jenis, ?string $dari, ?string $sampai): array
    {
        $laporan = $this->bangun($jenis, $dari, $sampai);

        return match ($jenis) {
            'penjualan' => [
                'judul' => 'Laporan Penjualan',
                'header' => ['Nomor Nota', 'Tanggal', 'Pelanggan', 'Metode', 'Status', 'Total', 'Sisa Tagihan'],
                'baris' => array_map(fn ($d) => [
                    $d['nomor_nota'], $d['tanggal'], $d['pelanggan'], $d['metode_pembayaran'],
                    $d['status'], $d['total'], $d['sisa_tagihan'],
                ], $laporan['daftar']),
            ],
            'pengeluaran' => [
                'judul' => 'Laporan Pengeluaran',
                'header' => ['Tanggal', 'Kategori', 'Keterangan', 'Jumlah'],
                'baris' => array_map(fn ($d) => [
                    $d['tanggal'], $d['kategori'], $d['keterangan'], $d['jumlah'],
                ], $laporan['daftar']),
            ],
            'laba-rugi' => [
                'judul' => 'Laporan Laba Rugi',
                'header' => ['Keterangan', 'Nilai'],
                'baris' => [
                    ['Pendapatan', $laporan['ringkasan']['pendapatan']],
                    ['Harga Pokok (HPP)', $laporan['ringkasan']['harga_pokok']],
                    ['Laba Kotor', $laporan['ringkasan']['laba_kotor']],
                    ['Pengeluaran Operasional', $laporan['ringkasan']['pengeluaran_operasional']],
                    ['Laba Bersih', $laporan['ringkasan']['laba_bersih']],
                ],
            ],
            'stok' => [
                'judul' => 'Laporan Stok',
                'header' => ['Kode', 'Nama Produk', 'Kategori', 'Stok', 'Satuan', 'Harga Modal', 'Nilai Stok', 'Status'],
                'baris' => array_map(fn ($d) => [
                    $d['kode'], $d['nama'], $d['kategori'], $d['stok_saat_ini'], $d['satuan'],
                    $d['harga_modal'], $d['nilai_stok'], $d['status_stok'],
                ], $laporan['daftar']),
            ],
            default => throw new \RuntimeException('Jenis laporan tidak dikenal.'),
        };
    }
}
