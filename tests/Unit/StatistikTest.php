<?php

namespace Tests\Unit;

use App\Support\Statistik;
use PHPUnit\Framework\TestCase;

/**
 * Menguji perhitungan statistik pada kelas App\Support\Statistik.
 */
class StatistikTest extends TestCase
{
    public function test_perubahan_naik_bila_nilai_sekarang_lebih_besar(): void
    {
        $hasil = Statistik::perubahan(120, 100);

        $this->assertSame('naik', $hasil['tren']);
        $this->assertSame(20.0, $hasil['persen']);
    }

    public function test_perubahan_turun_bila_nilai_sekarang_lebih_kecil(): void
    {
        $hasil = Statistik::perubahan(80, 100);

        $this->assertSame('turun', $hasil['tren']);
        $this->assertSame(-20.0, $hasil['persen']);
    }

    public function test_perubahan_tetap_bila_nilai_sama(): void
    {
        $hasil = Statistik::perubahan(100, 100);

        $this->assertSame('tetap', $hasil['tren']);
        $this->assertSame(0.0, $hasil['persen']);
    }

    public function test_perubahan_saat_nilai_sebelumnya_nol(): void
    {
        // Sebelumnya kosong, sekarang ada nilai -> dianggap naik 100%.
        $naik = Statistik::perubahan(50, 0);
        $this->assertSame('naik', $naik['tren']);
        $this->assertSame(100.0, $naik['persen']);

        // Sebelumnya kosong, sekarang juga kosong -> tetap.
        $tetap = Statistik::perubahan(0, 0);
        $this->assertSame('tetap', $tetap['tren']);
        $this->assertSame(0.0, $tetap['persen']);
    }

    public function test_margin_menghitung_persentase_laba(): void
    {
        // Laba 200 dari pendapatan 1000 berarti margin 20%.
        $this->assertSame(20.0, Statistik::margin(200, 1000));
        $this->assertSame(-10.0, Statistik::margin(-100, 1000));
    }

    public function test_margin_nol_bila_pendapatan_nol(): void
    {
        $this->assertSame(0.0, Statistik::margin(0, 0));
        $this->assertSame(0.0, Statistik::margin(100, 0));
    }
}
