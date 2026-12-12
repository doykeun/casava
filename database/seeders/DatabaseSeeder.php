<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Pemanggil utama semua seeder data awal CASAVA.
 *
 * Urutan penting: PembelianSeeder dijalankan SEBELUM PenjualanSeeder
 * agar stok barang cukup dan tidak menjadi minus.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PenggunaSeeder::class,
            ProfilUsahaSeeder::class,
            KategoriSeeder::class,
            ProdukSeeder::class,
            PelangganSeeder::class,
            PemasokSeeder::class,
            PembelianSeeder::class,
            PenjualanSeeder::class,
            KeuanganSeeder::class,
        ]);
    }
}
