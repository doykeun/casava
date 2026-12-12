<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\TransaksiKeuangan;
use Illuminate\Database\Seeder;

/**
 * Mengisi beberapa transaksi keuangan yang dicatat manual oleh pengguna
 * (di luar pemasukan penjualan dan pengeluaran pembelian yang otomatis).
 */
class KeuanganSeeder extends Seeder
{
    public function run(): void
    {
        $penggunaId = (int) Pengguna::where('username', 'admin')->value('id');
        $hariIni = now();

        $daftar = [
            [
                'jenis' => 'pemasukan',
                'kategori' => 'Lain-lain',
                'jumlah' => 500000,
                'hari' => 22,
                'keterangan' => 'Pendapatan jasa giling singkong.',
            ],
            [
                'jenis' => 'pengeluaran',
                'kategori' => 'Gaji',
                'jumlah' => 3000000,
                'hari' => 25,
                'keterangan' => 'Gaji karyawan pabrik bulan ini.',
            ],
            [
                'jenis' => 'pengeluaran',
                'kategori' => 'Listrik & Air',
                'jumlah' => 750000,
                'hari' => 18,
                'keterangan' => 'Tagihan listrik dan air produksi.',
            ],
            [
                'jenis' => 'pengeluaran',
                'kategori' => 'Transportasi',
                'jumlah' => 300000,
                'hari' => 10,
                'keterangan' => 'Biaya antar barang ke pelanggan.',
            ],
            [
                'jenis' => 'pengeluaran',
                'kategori' => 'Pemasaran',
                'jumlah' => 450000,
                'hari' => 6,
                'keterangan' => 'Cetak spanduk dan promosi online.',
            ],
        ];

        foreach ($daftar as $data) {
            // Kunci memakai jenis, kategori, dan keterangan supaya tidak dobel saat dijalankan ulang.
            TransaksiKeuangan::firstOrCreate(
                [
                    'jenis' => $data['jenis'],
                    'kategori' => $data['kategori'],
                    'keterangan' => $data['keterangan'],
                ],
                [
                    'jumlah' => $data['jumlah'],
                    'tanggal' => $hariIni->copy()->subDays($data['hari'])->toDateString(),
                    'pengguna_id' => $penggunaId,
                ],
            );
        }
    }
}
