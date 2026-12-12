<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Model "TransaksiKeuangan" (tabel: transaksi_keuangan).
 * Mencatat semua pemasukan dan pengeluaran usaha.
 */
class TransaksiKeuangan extends Model
{
    protected $table = 'transaksi_keuangan';

    protected $fillable = [
        'jenis',
        'kategori',
        'jumlah',
        'tanggal',
        'keterangan',
        'referensi_type',
        'referensi_id',
        'pengguna_id',
    ];

    protected $casts = [
        'jumlah' => 'float',
        'tanggal' => 'date',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    /**
     * Sumber transaksi otomatis (mis. Penjualan atau Pembelian).
     */
    public function referensi(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Filter transaksi berdasarkan rentang tanggal.
     */
    public function scopePeriode(Builder $query, ?string $dari, ?string $sampai): Builder
    {
        return $query
            ->when($dari, fn (Builder $q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn (Builder $q) => $q->whereDate('tanggal', '<=', $sampai));
    }
}
