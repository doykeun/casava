<?php

namespace Database\Seeders;

use App\Models\ProfilUsaha;
use Illuminate\Database\Seeder;

/**
 * Mengisi identitas pabrik.
 * Data ini tampil di header laporan dan di bagian bawah nota.
 */
class ProfilUsahaSeeder extends Seeder
{
    public function run(): void
    {
        ProfilUsaha::updateOrCreate(
            ['id' => 1],
            [
                'nama_usaha' => 'Pabrik Singkong CASAVA',
                'nama_pemilik' => 'Bapak Sutrisno',
                'alamat' => 'Jl. Raya Singkong No. 12, Bandung',
                'telepon' => '0812-3456-7890',
                'email' => 'usaha@casava.id',
                'npwp' => '12.345.678.9-012.000',
                'catatan_nota' => 'Terima kasih telah berbelanja. Barang yang sudah dibeli tidak dapat ditukar.',
            ],
        );
    }
}
