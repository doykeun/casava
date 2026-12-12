<?php

namespace Database\Seeders;

use App\Models\Pemasok;
use App\Models\Pembelian;
use App\Models\Pengguna;
use App\Models\TransaksiKeuangan;
use App\Services\LayananKeuangan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi data pembelian bahan baku dari pemasok.
 * Setiap pembelian otomatis ikut dicatat sebagai pengeluaran keuangan,
 * persis seperti yang dilakukan saat mencatat pembelian lewat aplikasi.
 */
class PembelianSeeder extends Seeder
{
    public function run(): void
    {
        $penggunaId = (int) Pengguna::where('username', 'admin')->value('id');
        $keuangan = app(LayananKeuangan::class);
        $hariIni = now();

        // Daftar pembelian: nama_bahan, satuan, jumlah, harga_satuan, pemasok, selisih hari.
        $daftar = [
            ['nama_bahan' => 'Singkong', 'satuan' => 'kg', 'jumlah' => 500, 'harga_satuan' => 4000, 'pemasok' => 'CV Tani Makmur', 'hari' => 50],
            ['nama_bahan' => 'Minyak Goreng', 'satuan' => 'liter', 'jumlah' => 100, 'harga_satuan' => 15000, 'pemasok' => 'Toko Sembako Jaya', 'hari' => 42],
            ['nama_bahan' => 'Kemasan Plastik', 'satuan' => 'pcs', 'jumlah' => 5000, 'harga_satuan' => 500, 'pemasok' => 'UD Kemasan Nusantara', 'hari' => 30],
            ['nama_bahan' => 'Gula', 'satuan' => 'kg', 'jumlah' => 200, 'harga_satuan' => 12000, 'pemasok' => 'Toko Sembako Jaya', 'hari' => 22],
            ['nama_bahan' => 'Garam', 'satuan' => 'kg', 'jumlah' => 50, 'harga_satuan' => 8000, 'pemasok' => 'Toko Sembako Jaya', 'hari' => 12],
            ['nama_bahan' => 'Gas LPG', 'satuan' => 'tabung', 'jumlah' => 20, 'harga_satuan' => 25000, 'pemasok' => 'Agen Gas Sejahtera', 'hari' => 5],
        ];

        DB::transaction(function () use ($daftar, $keuangan, $penggunaId, $hariIni) {
            foreach ($daftar as $index => $data) {
                $tanggal = $hariIni->copy()->subDays($data['hari'])->toDateString();
                $total = round((float) $data['jumlah'] * (float) $data['harga_satuan'], 2);
                $nomorFaktur = 'PB-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);

                $pembelian = Pembelian::firstOrCreate(
                    ['nomor_faktur' => $nomorFaktur],
                    [
                        'pemasok_id' => Pemasok::where('nama', $data['pemasok'])->value('id'),
                        'tanggal' => $tanggal,
                        'nama_bahan' => $data['nama_bahan'],
                        'jumlah' => $data['jumlah'],
                        'satuan' => $data['satuan'],
                        'harga_satuan' => $data['harga_satuan'],
                        'total' => $total,
                        'catatan' => 'Pembelian bahan baku rutin.',
                        'pengguna_id' => $penggunaId,
                    ],
                );

                // Lewati pencatatan keuangan bila pembelian ini sudah ada (aman saat dijalankan ulang).
                if (! $pembelian->wasRecentlyCreated) {
                    continue;
                }

                TransaksiKeuangan::create([
                    'jenis' => 'pengeluaran',
                    // Kategori disamakan dengan aturan pada LayananKeuangan.
                    'kategori' => $keuangan->kategoriUntukBahan($pembelian->nama_bahan),
                    'jumlah' => (float) $pembelian->total,
                    'tanggal' => $pembelian->tanggal?->toDateString() ?? $tanggal,
                    'keterangan' => 'Pembelian '.$pembelian->nama_bahan.' '.(float) $pembelian->jumlah.' '.$pembelian->satuan,
                    'referensi_type' => Pembelian::class,
                    'referensi_id' => $pembelian->id,
                    'pengguna_id' => $penggunaId,
                ]);
            }
        });
    }
}
