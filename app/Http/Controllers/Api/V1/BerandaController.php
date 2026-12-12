<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\LayananBeranda;

/**
 * Mengembalikan data untuk halaman Beranda (dashboard) aplikasi.
 */
class BerandaController extends Controller
{
    /**
     * Hanya ada satu pekerjaan di sini, sehingga dipakai gaya "invokable".
     */
    public function __invoke(LayananBeranda $layanan)
    {
        return $this->sukses($layanan->bangun(), 'Data beranda berhasil diambil.');
    }
}
