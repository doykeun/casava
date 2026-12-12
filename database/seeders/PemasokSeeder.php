<?php

namespace Database\Seeders;

use App\Models\Pemasok;
use Illuminate\Database\Seeder;

/**
 * Mengisi daftar pemasok bahan baku pabrik.
 */
class PemasokSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            [
                'nama' => 'CV Tani Makmur',
                'nama_kontak' => 'Pak Harso',
                'telepon' => '0812-1234-5678',
                'email' => 'tanimakmur@email.com',
                'alamat' => 'Desa Sukatani, Subang',
                'catatan' => 'Pemasok singkong utama.',
            ],
            [
                'nama' => 'Toko Sembako Jaya',
                'nama_kontak' => 'Bu Yuni',
                'telepon' => '0813-2345-6789',
                'email' => 'sembakojaya@email.com',
                'alamat' => 'Pasar Induk Caringin, Bandung',
                'catatan' => 'Menyediakan minyak, gula, dan garam.',
            ],
            [
                'nama' => 'UD Kemasan Nusantara',
                'nama_kontak' => 'Pak Dedi',
                'telepon' => '0815-3456-7890',
                'email' => 'kemasannusantara@email.com',
                'alamat' => 'Jl. Industri No. 10, Bandung',
                'catatan' => 'Pemasok kemasan plastik.',
            ],
            [
                'nama' => 'Agen Gas Sejahtera',
                'nama_kontak' => 'Pak Iwan',
                'telepon' => '0817-4567-8901',
                'email' => null,
                'alamat' => 'Jl. Cihampelas No. 88, Bandung',
                'catatan' => 'Pemasok gas LPG untuk produksi.',
            ],
        ];

        foreach ($daftar as $pemasok) {
            Pemasok::updateOrCreate(['nama' => $pemasok['nama']], $pemasok);
        }
    }
}
