<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Model "PergerakanStok" (tabel: pergerakan_stok).
 * Catatan setiap perubahan stok produk (masuk/keluar).
 */
class PergerakanStok extends Model
{
    protected $table = 'pergerakan_stok';

    protected $fillable = [
        'produk_id',
        'jenis',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'keterangan',
        'referensi_type',
        'referensi_id',
        'tanggal',
        'pengguna_id',
    ];

    protected $casts = [
        'jumlah' => 'float',
        'stok_sebelum' => 'float',
        'stok_sesudah' => 'float',
        'tanggal' => 'date',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    /**
     * Sumber pergerakan ini (misalnya data Penjualan atau Pembelian).
     * Relasi "polymorphic": satu kolom bisa menunjuk ke berbagai tabel.
     */
    public function referensi(): MorphTo
    {
        return $this->morphTo();
    }
}
