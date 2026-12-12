<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

/**
 * Mengisi daftar pelanggan: campuran pelanggan umum dan reseller.
 */
class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            [
                'nama' => 'Ibu Siti Aminah',
                'jenis' => 'umum',
                'telepon' => '0812-1111-2222',
                'email' => 'siti.aminah@email.com',
                'alamat' => 'Jl. Melati No. 5, Bandung',
                'catatan' => 'Pelanggan langganan tiap minggu.',
            ],
            [
                'nama' => 'Bapak Andi Wijaya',
                'jenis' => 'umum',
                'telepon' => '0813-3333-4444',
                'email' => null,
                'alamat' => 'Jl. Kenanga No. 8, Cimahi',
                'catatan' => null,
            ],
            [
                'nama' => 'Toko Sembako Berkah',
                'jenis' => 'reseller',
                'telepon' => '0815-5555-6666',
                'email' => 'berkah.toko@email.com',
                'alamat' => 'Pasar Baru Blok C, Bandung',
                'catatan' => 'Ambil barang dalam jumlah banyak.',
            ],
            [
                'nama' => 'Warung Bu Rina',
                'jenis' => 'reseller',
                'telepon' => '0817-7777-8888',
                'email' => null,
                'alamat' => 'Jl. Anggrek No. 21, Bandung',
                'catatan' => 'Sering ambil kredit (tempo).',
            ],
            [
                'nama' => 'Ibu Dewi Lestari',
                'jenis' => 'umum',
                'telepon' => '0819-9999-0000',
                'email' => 'dewi.lestari@email.com',
                'alamat' => 'Jl. Mawar No. 3, Bandung',
                'catatan' => null,
            ],
            [
                'nama' => 'Toko Oleh-Oleh Nusantara',
                'jenis' => 'reseller',
                'telepon' => '0821-2222-3333',
                'email' => 'oleholeh.nusantara@email.com',
                'alamat' => 'Jl. Pasteur No. 45, Bandung',
                'catatan' => 'Pelanggan reseller terbesar.',
            ],
        ];

        foreach ($daftar as $pelanggan) {
            Pelanggan::updateOrCreate(['nama' => $pelanggan['nama']], $pelanggan);
        }
    }
}
