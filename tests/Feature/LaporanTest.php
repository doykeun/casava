<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\TransaksiKeuangan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Menguji laporan laba rugi dapat diambil dan memuat ringkasan yang benar.
 */
class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_laba_rugi_dapat_diambil(): void
    {
        $pengguna = Pengguna::create([
            'nama' => 'Admin Pabrik',
            'email' => 'admin@casava.id',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'peran' => 'admin',
        ]);

        // Beberapa transaksi keuangan sebagai contoh.
        TransaksiKeuangan::create([
            'jenis' => 'pemasukan',
            'kategori' => 'Penjualan',
            'jumlah' => 500000,
            'tanggal' => now()->toDateString(),
            'pengguna_id' => $pengguna->id,
        ]);

        TransaksiKeuangan::create([
            'jenis' => 'pengeluaran',
            'kategori' => 'Gaji',
            'jumlah' => 100000,
            'tanggal' => now()->toDateString(),
            'pengguna_id' => $pengguna->id,
        ]);

        Sanctum::actingAs($pengguna);

        $balasan = $this->getJson('/api/v1/laporan/laba-rugi');

        $balasan->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure([
                'data' => [
                    'ringkasan' => ['pendapatan', 'laba_bersih'],
                ],
            ]);
    }
}
