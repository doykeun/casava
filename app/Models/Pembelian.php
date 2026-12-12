<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model "Pembelian" (tabel: pembelian).
 * Catatan pembelian bahan baku dari pemasok.
 */
class Pembelian extends Model
{
    protected $table = 'pembelian';

    protected $fillable = [
        'pemasok_id',
        'nomor_faktur',
        'tanggal',
        'nama_bahan',
        'jumlah',
        'satuan',
        'harga_satuan',
        'total',
        'catatan',
        'pengguna_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'float',
        'harga_satuan' => 'float',
        'total' => 'float',
    ];

    public function pemasok(): BelongsTo
    {
        return $this->belongsTo(Pemasok::class, 'pemasok_id');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }
}
