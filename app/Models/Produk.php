<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model "Produk" (tabel: produk).
 * Menyimpan data barang, harga, dan stok.
 */
class Produk extends Model
{
    use SoftDeletes;

    protected $table = 'produk';

    protected $fillable = [
        'kode',
        'nama',
        'kategori_id',
        'satuan',
        'harga_modal',
        'harga_jual',
        'stok_saat_ini',
        'stok_minimum',
        'gambar',
        'aktif',
    ];

    protected $casts = [
        'harga_modal' => 'float',
        'harga_jual' => 'float',
        'stok_saat_ini' => 'float',
        'stok_minimum' => 'float',
        'aktif' => 'boolean',
    ];

    // Tiga nilai tambahan ini otomatis disertakan saat produk dikirim sebagai JSON.
    protected $appends = ['status_stok', 'nilai_stok', 'gambar_url'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function pergerakanStok(): HasMany
    {
        return $this->hasMany(PergerakanStok::class, 'produk_id');
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'produk_id');
    }

    /**
     * Filter pencarian berdasarkan nama atau kode produk.
     */
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        return $query->when($kata, function (Builder $q) use ($kata) {
            $q->where(function (Builder $w) use ($kata) {
                $w->where('nama', 'like', "%{$kata}%")
                    ->orWhere('kode', 'like', "%{$kata}%");
            });
        });
    }

    /**
     * Hanya mengambil produk yang stoknya sudah menipis atau habis.
     */
    public function scopeStokMenipis(Builder $query): Builder
    {
        return $query->whereColumn('stok_saat_ini', '<=', 'stok_minimum');
    }

    /**
     * Status stok: "habis", "menipis", atau "aman".
     */
    public function getStatusStokAttribute(): string
    {
        if ($this->stok_saat_ini <= 0) {
            return 'habis';
        }

        if ($this->stok_saat_ini <= $this->stok_minimum) {
            return 'menipis';
        }

        return 'aman';
    }

    /**
     * Nilai persediaan = stok saat ini x harga modal.
     */
    public function getNilaiStokAttribute(): float
    {
        return round($this->stok_saat_ini * $this->harga_modal, 2);
    }

    /**
     * Alamat lengkap gambar produk (untuk ditampilkan aplikasi).
     */
    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (str_starts_with($this->gambar, 'http')) {
            return $this->gambar;
        }

        return asset('storage/'.$this->gambar);
    }
}
