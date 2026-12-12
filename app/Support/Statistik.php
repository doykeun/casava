<?php

namespace App\Support;

/**
 * Kumpulan perhitungan statistik sederhana untuk kartu ringkasan di Beranda
 * dan laporan (misalnya: naik/turun penjualan, margin laba).
 */
class Statistik
{
    /**
     * Menghitung persentase perubahan dan arah tren.
     *
     * Contoh: penjualan bulan ini 120, bulan lalu 100 -> perubahan +20%.
     *
     * @return array{persen: float, tren: string} tren bernilai 'naik', 'turun', atau 'tetap'.
     */
    public static function perubahan(float $sekarang, float $sebelumnya): array
    {
        if ($sebelumnya == 0.0) {
            // Bila sebelumnya nol, kita anggap naik 100% jika ada nilai, atau tetap jika kosong.
            $persen = $sekarang > 0 ? 100.0 : 0.0;
        } else {
            $persen = (($sekarang - $sebelumnya) / abs($sebelumnya)) * 100;
        }

        $tren = 'tetap';
        if ($persen > 0) {
            $tren = 'naik';
        } elseif ($persen < 0) {
            $tren = 'turun';
        }

        return [
            'persen' => round($persen, 1),
            'tren' => $tren,
        ];
    }

    /**
     * Menghitung margin (%) = laba dibagi pendapatan dikali 100.
     */
    public static function margin(float $laba, float $pendapatan): float
    {
        if ($pendapatan == 0.0) {
            return 0.0;
        }

        return round(($laba / $pendapatan) * 100, 1);
    }
}
