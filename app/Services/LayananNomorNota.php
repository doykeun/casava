<?php

namespace App\Services;

use App\Models\Penjualan;

/**
 * Membuat nomor nota penjualan otomatis dan berurutan.
 * Contoh hasil: INV-0001, INV-0002, INV-0003, ...
 */
class LayananNomorNota
{
    public function berikutnya(): string
    {
        // lockForUpdate() mencegah dua pengguna mendapat nomor nota yang sama
        // saat mencatat penjualan pada waktu hampir bersamaan.
        $terakhir = Penjualan::orderByDesc('id')->lockForUpdate()->value('nomor_nota');

        $angka = 0;
        if ($terakhir && preg_match('/INV-(\d+)/', $terakhir, $cocok)) {
            $angka = (int) $cocok[1];
        }

        return 'INV-'.str_pad((string) ($angka + 1), 4, '0', STR_PAD_LEFT);
    }
}
