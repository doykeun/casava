<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model "ProfilUsaha" (tabel: profil_usaha).
 * Menyimpan identitas pabrik yang dipakai di header laporan dan nota.
 */
class ProfilUsaha extends Model
{
    protected $table = 'profil_usaha';

    protected $fillable = [
        'nama_usaha',
        'nama_pemilik',
        'alamat',
        'telepon',
        'email',
        'npwp',
        'logo',
        'catatan_nota',
    ];

    /**
     * Mengambil profil usaha yang aktif.
     * Karena hanya ada satu profil usaha, kita selalu memakai baris id = 1.
     * Bila belum ada, otomatis dibuatkan nilai awal.
     */
    public static function saatIni(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            ['nama_usaha' => 'Pabrik Singkong CASAVA']
        );
    }
}
