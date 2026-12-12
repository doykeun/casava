<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model "Pemasok" (tabel: pemasok).
 * Penyedia bahan baku untuk pabrik.
 */
class Pemasok extends Model
{
    protected $table = 'pemasok';

    protected $fillable = [
        'nama',
        'nama_kontak',
        'telepon',
        'email',
        'alamat',
        'catatan',
    ];

    protected $appends = ['inisial'];

    public function pembelian(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'pemasok_id');
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        return $query->when($kata, function (Builder $q) use ($kata) {
            $q->where(function (Builder $w) use ($kata) {
                $w->where('nama', 'like', "%{$kata}%")
                    ->orWhere('telepon', 'like', "%{$kata}%");
            });
        });
    }

    /**
     * Mengambil maksimal 2 huruf awal dari nama untuk avatar.
     */
    public function getInisialAttribute(): string
    {
        $bagian = preg_split('/\s+/', trim((string) $this->nama)) ?: [];
        $inisial = '';

        foreach ($bagian as $kata) {
            if ($kata === '') {
                continue;
            }

            $inisial .= mb_strtoupper(mb_substr($kata, 0, 1));

            if (mb_strlen($inisial) >= 2) {
                break;
            }
        }

        return $inisial !== '' ? $inisial : 'PM';
    }
}
