<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

/**
 * Mengisi daftar kategori produk pabrik.
 */
class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            [
                'nama' => 'Keripik Singkong',
                'deskripsi' => 'Olahan singkong yang digoreng renyah dengan aneka bumbu.',
            ],
            [
                'nama' => 'Keripik Pisang',
                'deskripsi' => 'Irisan pisang goreng renyah, tersedia rasa manis dan coklat.',
            ],
            [
                'nama' => 'Sale Pisang',
                'deskripsi' => 'Pisang olahan yang dikeringkan lalu digoreng, teksturnya lembut.',
            ],
            [
                'nama' => 'Tepung Singkong',
                'deskripsi' => 'Tepung halus dari singkong, cocok untuk bahan gorengan dan kue.',
            ],
        ];

        foreach ($daftar as $kategori) {
            Kategori::updateOrCreate(['nama' => $kategori['nama']], $kategori);
        }
    }
}
