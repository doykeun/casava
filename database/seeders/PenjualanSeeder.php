<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\Pengguna;
use App\Models\Penjualan;
use App\Models\PergerakanStok;
use App\Models\Produk;
use App\Models\TransaksiKeuangan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi data penjualan beserta rincian barangnya.
 * Setiap barang yang terjual otomatis mengurangi stok, mencatat pergerakan stok,
 * dan uang yang diterima dicatat sebagai pemasukan keuangan.
 */
class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $penggunaId = (int) Pengguna::where('username', 'admin')->value('id');
        $hariIni = now();

        // Rencana nota: nomor, metode, pelanggan, selisih hari, diskon, pembayaran, dan daftar barang.
        $daftar = [
            [
                'nomor' => 'INV-0001', 'metode' => 'tunai', 'pelanggan' => 'Ibu Siti Aminah', 'hari' => 58,
                'diskon' => 0, 'items' => [['PRD-001', 5], ['PRD-004', 3]],
            ],
            [
                'nomor' => 'INV-0002', 'metode' => 'tunai', 'pelanggan' => 'Bapak Andi Wijaya', 'hari' => 50,
                'diskon' => 0, 'items' => [['PRD-002', 4]],
            ],
            [
                'nomor' => 'INV-0003', 'metode' => 'transfer', 'pelanggan' => 'Toko Sembako Berkah', 'hari' => 40,
                'diskon' => 0, 'items' => [['PRD-008', 10], ['PRD-009', 5]],
            ],
            [
                'nomor' => 'INV-0004', 'metode' => 'tunai', 'pelanggan' => 'Ibu Dewi Lestari', 'hari' => 32,
                'diskon' => 0, 'items' => [['PRD-006', 2], ['PRD-007', 1], ['PRD-010', 3]],
            ],
            [
                'nomor' => 'INV-0005', 'metode' => 'tempo', 'pelanggan' => 'Warung Bu Rina', 'hari' => 25,
                'diskon' => 0, 'dibayar' => 0, 'items' => [['PRD-001', 10], ['PRD-002', 5]],
            ],
            [
                'nomor' => 'INV-0006', 'metode' => 'tempo', 'pelanggan' => 'Toko Oleh-Oleh Nusantara', 'hari' => 18,
                'diskon' => 2000, 'dibayar' => 50000, 'items' => [['PRD-004', 6], ['PRD-006', 4]],
            ],
            [
                'nomor' => 'INV-0007', 'metode' => 'tempo', 'pelanggan' => 'Toko Sembako Berkah', 'hari' => 10,
                'diskon' => 0, 'dibayar' => 'penuh', 'items' => [['PRD-008', 20]],
            ],
            [
                'nomor' => 'INV-0008', 'metode' => 'transfer', 'pelanggan' => 'Toko Sembako Berkah', 'hari' => 3,
                'diskon' => 0, 'items' => [['PRD-001', 3], ['PRD-010', 2]],
            ],
        ];

        DB::transaction(function () use ($daftar, $penggunaId, $hariIni) {
            foreach ($daftar as $rencana) {
                $tanggal = $hariIni->copy()->subDays($rencana['hari']);

                // 1) Hitung subtotal dari harga jual produk saat ini.
                $rincian = [];
                $subtotal = 0.0;

                foreach ($rencana['items'] as [$kode, $jumlah]) {
                    $produk = Produk::where('kode', $kode)->firstOrFail();
                    $harga = (float) $produk->harga_jual;
                    $barisSubtotal = round($harga * $jumlah, 2);
                    $subtotal += $barisSubtotal;

                    $rincian[] = [
                        'produk' => $produk,
                        'nama_produk' => $produk->nama,
                        'harga_satuan' => $harga,
                        'jumlah' => $jumlah,
                        'subtotal' => $barisSubtotal,
                    ];
                }

                $diskon = (float) ($rencana['diskon'] ?? 0);
                $total = max(0, $subtotal - $diskon);
                $metode = $rencana['metode'];

                // 2) Tentukan status pembayaran.
                if (in_array($metode, ['tunai', 'transfer'], true)) {
                    $dibayar = $total;
                    $status = 'lunas';
                } else {
                    $nilaiDibayar = $rencana['dibayar'] ?? 0;
                    $dibayar = $nilaiDibayar === 'penuh' ? $total : min((float) $nilaiDibayar, $total);
                    $status = $dibayar >= $total ? 'lunas' : ($dibayar > 0 ? 'sebagian' : 'belum_lunas');
                }

                $jatuhTempo = $metode === 'tempo' ? $tanggal->copy()->addDays(30)->toDateString() : null;

                // 3) Simpan nota (aman dijalankan ulang karena kunci memakai nomor_nota).
                $penjualan = Penjualan::firstOrCreate(
                    ['nomor_nota' => $rencana['nomor']],
                    [
                        'pelanggan_id' => Pelanggan::where('nama', $rencana['pelanggan'])->value('id'),
                        'tanggal' => $tanggal->toDateString(),
                        'metode_pembayaran' => $metode,
                        'status' => $status,
                        'subtotal' => $subtotal,
                        'diskon' => $diskon,
                        'total' => $total,
                        'jumlah_dibayar' => $dibayar,
                        'sisa_tagihan' => round($total - $dibayar, 2),
                        'jatuh_tempo' => $jatuhTempo,
                        'catatan' => null,
                        'pengguna_id' => $penggunaId,
                    ],
                );

                if (! $penjualan->wasRecentlyCreated) {
                    continue;
                }

                // 4) Simpan rincian + kurangi stok + catat pergerakan stok.
                foreach ($rincian as $r) {
                    $penjualan->detail()->create([
                        'produk_id' => $r['produk']->id,
                        'nama_produk' => $r['nama_produk'],
                        'harga_satuan' => $r['harga_satuan'],
                        'jumlah' => $r['jumlah'],
                        'subtotal' => $r['subtotal'],
                    ]);

                    $produk = Produk::where('kode', $r['produk']->kode)->firstOrFail();
                    $sebelum = (float) $produk->stok_saat_ini;
                    $sesudah = $sebelum - (float) $r['jumlah'];
                    $produk->update(['stok_saat_ini' => $sesudah]);

                    PergerakanStok::create([
                        'produk_id' => $produk->id,
                        'jenis' => 'keluar',
                        'jumlah' => $r['jumlah'],
                        'stok_sebelum' => $sebelum,
                        'stok_sesudah' => $sesudah,
                        'keterangan' => 'Penjualan '.$penjualan->nomor_nota,
                        'referensi_type' => Penjualan::class,
                        'referensi_id' => $penjualan->id,
                        'tanggal' => $tanggal->toDateString(),
                        'pengguna_id' => $penggunaId,
                    ]);
                }

                // 5) Catat pemasukan sesuai jumlah uang yang benar-benar diterima.
                if ($dibayar > 0) {
                    TransaksiKeuangan::create([
                        'jenis' => 'pemasukan',
                        'kategori' => 'Penjualan',
                        'jumlah' => $dibayar,
                        'tanggal' => $tanggal->toDateString(),
                        'keterangan' => 'Pembayaran nota '.$penjualan->nomor_nota,
                        'referensi_type' => Penjualan::class,
                        'referensi_id' => $penjualan->id,
                        'pengguna_id' => $penggunaId,
                    ]);
                }
            }
        });
    }
}
