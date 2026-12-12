<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model "Penjualan" (tabel: penjualan).
 * Data kepala transaksi penjualan (nota). Rincian barang ada di DetailPenjualan.
 */
class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
        'nomor_nota',
        'pelanggan_id',
        'tanggal',
        'metode_pembayaran',
        'status',
        'subtotal',
        'diskon',
        'total',
        'jumlah_dibayar',
        'sisa_tagihan',
        'jatuh_tempo',
        'catatan',
        'pengguna_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jatuh_tempo' => 'date',
        'subtotal' => 'float',
        'diskon' => 'float',
        'total' => 'float',
        'jumlah_dibayar' => 'float',
        'sisa_tagihan' => 'float',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'penjualan_id');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    /**
     * Filter daftar penjualan berdasarkan rentang tanggal dan status.
     */
    public function scopeFilter(Builder $query, ?string $dari, ?string $sampai, ?string $status): Builder
    {
        return $query
            ->when($dari, fn (Builder $q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn (Builder $q) => $q->whereDate('tanggal', '<=', $sampai))
            ->when($status, fn (Builder $q) => $q->where('status', $status));
    }
}
