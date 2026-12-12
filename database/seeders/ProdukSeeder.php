<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

/**
 * Mengisi daftar produk beserta harga dan stok awalnya.
 * Dua produk sengaja dibuat stoknya menipis/habis supaya fitur
 * peringatan "stok menipis" bisa langsung dicoba.
 */
class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            [
                'kode' => 'PRD-001',
                'nama' => 'Keripik Singkong Original',
                'kategori' => 'Keripik Singkong',
                'satuan' => 'bungkus',
                'harga_modal' => 8000,
                'harga_jual' => 12000,
                'stok_saat_ini' => 120,
                'stok_minimum' => 20,
            ],
            [
                'kode' => 'PRD-002',
                'nama' => 'Keripik Singkong Pedas',
                'kategori' => 'Keripik Singkong',
                'satuan' => 'bungkus',
                'harga_modal' => 8500,
                'harga_jual' => 13000,
                'stok_saat_ini' => 100,
                'stok_minimum' => 20,
            ],
            [
                'kode' => 'PRD-003',
                'nama' => 'Keripik Singkong Balado',
                'kategori' => 'Keripik Singkong',
                'satuan' => 'bungkus',
                'harga_modal' => 8500,
                'harga_jual' => 13000,
                'stok_saat_ini' => 8,
                'stok_minimum' => 15,
            ],
            [
                'kode' => 'PRD-004',
                'nama' => 'Keripik Pisang Manis',
                'kategori' => 'Keripik Pisang',
                'satuan' => 'bungkus',
                'harga_modal' => 7000,
                'harga_jual' => 11000,
                'stok_saat_ini' => 90,
                'stok_minimum' => 15,
            ],
            [
                'kode' => 'PRD-005',
                'nama' => 'Keripik Pisang Coklat',
                'kategori' => 'Keripik Pisang',
                'satuan' => 'bungkus',
                'harga_modal' => 7500,
                'harga_jual' => 11500,
                'stok_saat_ini' => 0,
                'stok_minimum' => 10,
            ],
            [
                'kode' => 'PRD-006',
                'nama' => 'Sale Pisang Klasik',
                'kategori' => 'Sale Pisang',
                'satuan' => 'bungkus',
                'harga_modal' => 9000,
                'harga_jual' => 14000,
                'stok_saat_ini' => 70,
                'stok_minimum' => 15,
            ],
            [
                'kode' => 'PRD-007',
                'nama' => 'Sale Pisang Keju',
                'kategori' => 'Sale Pisang',
                'satuan' => 'bungkus',
                'harga_modal' => 10000,
                'harga_jual' => 15000,
                'stok_saat_ini' => 60,
                'stok_minimum' => 15,
            ],
            [
                'kode' => 'PRD-008',
                'nama' => 'Tepung Singkong Halus',
                'kategori' => 'Tepung Singkong',
                'satuan' => 'kg',
                'harga_modal' => 6000,
                'harga_jual' => 9000,
                'stok_saat_ini' => 200,
                'stok_minimum' => 30,
            ],
            [
                'kode' => 'PRD-009',
                'nama' => 'Tepung Singkong Goreng',
                'kategori' => 'Tepung Singkong',
                'satuan' => 'kg',
                'harga_modal' => 6500,
                'harga_jual' => 9500,
                'stok_saat_ini' => 150,
                'stok_minimum' => 30,
            ],
            [
                'kode' => 'PRD-010',
                'nama' => 'Keripik Singkong Rumput Laut',
                'kategori' => 'Keripik Singkong',
                'satuan' => 'bungkus',
                'harga_modal' => 9000,
                'harga_jual' => 13500,
                'stok_saat_ini' => 80,
                'stok_minimum' => 20,
            ],
        ];

        foreach ($daftar as $produk) {
            // Cari kategori berdasarkan namanya, lalu simpan id-nya.
            $kategori = Kategori::where('nama', $produk['kategori'])->first();

            Produk::updateOrCreate(
                ['kode' => $produk['kode']],
                [
                    'nama' => $produk['nama'],
                    'kategori_id' => $kategori?->id,
                    'satuan' => $produk['satuan'],
                    'harga_modal' => $produk['harga_modal'],
                    'harga_jual' => $produk['harga_jual'],
                    'stok_saat_ini' => $produk['stok_saat_ini'],
                    'stok_minimum' => $produk['stok_minimum'],
                    'aktif' => true,
                ],
            );
        }
    }
}
