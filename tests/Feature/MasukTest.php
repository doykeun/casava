<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Menguji proses masuk (login) dan pengambilan data pengguna.
 */
class MasukTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Menyiapkan satu akun untuk diuji.
     */
    private function buatPengguna(): Pengguna
    {
        return Pengguna::create([
            'nama' => 'Admin Pabrik',
            'email' => 'admin@casava.id',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'peran' => 'admin',
        ]);
    }

    public function test_masuk_dengan_data_benar_mengembalikan_token(): void
    {
        $this->buatPengguna();

        $balasan = $this->postJson('/api/v1/masuk', [
            'email' => 'admin@casava.id',
            'password' => 'password',
        ]);

        $balasan->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_masuk_dengan_kata_sandi_salah_gagal_validasi(): void
    {
        $this->buatPengguna();

        $balasan = $this->postJson('/api/v1/masuk', [
            'email' => 'admin@casava.id',
            'password' => 'salah',
        ]);

        $balasan->assertStatus(422)
            ->assertJson(['success' => false]);
    }

    public function test_saya_tanpa_token_menghasilkan_401(): void
    {
        $balasan = $this->getJson('/api/v1/saya');

        $balasan->assertStatus(401);
    }
}
