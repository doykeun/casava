<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Model "Pengguna" (tabel: pengguna).
 * Mewakili akun yang bisa login ke aplikasi.
 */
class Pengguna extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'nama',
        'email',
        'username',
        'password',
        'peran',
    ];

    // Kolom yang tidak boleh ikut tampil saat data dikirim sebagai JSON.
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            // Kata sandi otomatis dienkripsi saat disimpan.
            'password' => 'hashed',
        ];
    }

    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'pengguna_id');
    }

    public function pergerakanStok(): HasMany
    {
        return $this->hasMany(PergerakanStok::class, 'pengguna_id');
    }

    public function transaksiKeuangan(): HasMany
    {
        return $this->hasMany(TransaksiKeuangan::class, 'pengguna_id');
    }
}
