<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Mengisi data awal akun pengguna.
 * Ada dua akun: admin (pengelola penuh) dan kasir (melayani penjualan).
 */
class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin pabrik (sama dengan "Akun demo" pada layar Masuk).
        Pengguna::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Admin Pabrik',
                'email' => 'admin@pabriksingkong.id',
                'password' => Hash::make('admin123'),
                'peran' => 'admin',
            ],
        );

        // Akun kasir yang bertugas di depan.
        Pengguna::updateOrCreate(
            ['username' => 'kasir'],
            [
                'nama' => 'Kasir Satu',
                'email' => 'kasir@pabriksingkong.id',
                'password' => Hash::make('kasir123'),
                'peran' => 'kasir',
            ],
        );
    }
}
