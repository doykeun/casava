<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\Produk;
use App\Models\TransaksiKeuangan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Menguji pembuatan penjualan: stok berkurang, nota tersimpan,
 * pemasukan tercatat, dan stok tidak cukup ditolak.
 */
class PenjualanTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Menyiapkan akun dan satu produk dengan stok terbatas.
     */
    private function siapkan(): array
    {
        $pengguna = Pengguna::create([
            'nama' => 'Admin Pabrik',
            'email' => 'admin@casava.id',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'peran' => 'admin',
        ]);

        $produk = Produk::create([
            'kode' => 'PRD-001',
            'nama' => 'Keripik Singkong Original',
            'satuan' => 'bungkus',
            'harga_modal' => 8000,
            'harga_jual' => 12000,
            'stok_saat_ini' => 10,
            'stok_minimum' => 2,
            'aktif' => true,
        ]);

        Sanctum::actingAs($pengguna);

        return [$pengguna, $produk];
    }

    public function test_menyimpan_penjualan_tunai_mengurangi_stok_dan_mencatat_pemasukan(): void
    {
        [$pengguna, $produk] = $this->siapkan();

        $balasan = $this->postJson('/api/v1/penjualan', [
            'metode_pembayaran' => 'tunai',
            'item' => [
                ['produk_id' => $produk->id, 'jumlah' => 3],
            ],
        ]);

        $balasan->assertStatus(201)
            ->assertJson(['success' => true]);

        // Stok produk berkurang dari 10 menjadi 7.
        $this->assertSame(7.0, (float) $produk->fresh()->stok_saat_ini);

        // Nota penjualan tersimpan.
        $this->assertDatabaseCount('penjualan', 1);

        // Pemasukan keuangan ikut tercatat.
        $this->assertTrue(
            TransaksiKeuangan::where('jenis', 'pemasukan')->exists()
        );
    }

    public function test_menjual_melebihi_stok_ditolak(): void
    {
        [$pengguna, $produk] = $this->siapkan();

        $balasan = $this->postJson('/api/v1/penjualan', [
            'metode_pembayaran' => 'tunai',
            'item' => [
                ['produk_id' => $produk->id, 'jumlah' => 100],
            ],
        ]);

        $balasan->assertStatus(422)
            ->assertJson(['success' => false]);

        // Stok tidak berubah karena penjualan gagal.
        $this->assertSame(10.0, (float) $produk->fresh()->stok_saat_ini);
    }
}
