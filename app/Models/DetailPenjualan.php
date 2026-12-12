<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model "DetailPenjualan" (tabel: detail_penjualan).
 * Satu baris mewakili satu jenis barang di dalam sebuah nota.
 */
class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualan';

    protected $fillable = [
        'penjualan_id',
        'produk_id',
        'nama_produk',
        'harga_satuan',
        'jumlah',
        'subtotal',
    ];

    protected $casts = [
        'harga_satuan' => 'float',
        'jumlah' => 'float',
        'subtotal' => 'float',
    ];

    public function penjualan(): BelongsTo
    {
        return $this->belongsTo(Penjualan::class, 'penjualan_id');
    }

    /**
     * Produk terkait. Memakai withTrashed() agar tetap bisa dibaca
     * walaupun produknya sudah "dihapus lunak" (soft delete).
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id')->withTrashed();
    }
}
