<?php

use App\Http\Controllers\Api\V1\BerandaController;
use App\Http\Controllers\Api\V1\KeuanganController;
use App\Http\Controllers\Api\V1\LaporanController;
use App\Http\Controllers\Api\V1\MasukController;
use App\Http\Controllers\Api\V1\PelangganController;
use App\Http\Controllers\Api\V1\PembelianController;
use App\Http\Controllers\Api\V1\PemasokController;
use App\Http\Controllers\Api\V1\PenjualanController;
use App\Http\Controllers\Api\V1\PergerakanStokController;
use App\Http\Controllers\Api\V1\ProdukController;
use App\Http\Controllers\Api\V1\ProfilUsahaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute API CASAVA (versi 1)
|--------------------------------------------------------------------------
| Semua alamat di bawah otomatis berawalan "/api" (lihat bootstrap/app.php),
| sehingga alamat lengkapnya menjadi "/api/v1/...".
*/

Route::prefix('v1')->group(function () {

    // ======================== RUTE PUBLIK (tanpa login) ========================
    // Pembatas 6 percobaan per menit agar tidak mudah dibobol.
    Route::post('masuk', [MasukController::class, 'masuk'])->middleware('throttle:login');

    // ==================== RUTE WAJIB LOGIN (token Sanctum) ====================
    Route::middleware('auth:sanctum')->group(function () {

        // --- Akun pengguna ---
        Route::post('keluar', [MasukController::class, 'keluar']);
        Route::get('saya', [MasukController::class, 'saya']);
        Route::put('akun', [MasukController::class, 'ubahAkun']);

        // --- Beranda (dashboard) ---
        Route::get('beranda', BerandaController::class);

        // --- Produk & stok ---
        // Catatan: rute statis ("produk/kategori", "produk/{produk}/riwayat-stok")
        // HARUS diletakkan sebelum rute berparameter "produk/{produk}".
        Route::get('produk/kategori', [ProdukController::class, 'kategori']);
        Route::get('produk/{produk}/riwayat-stok', [ProdukController::class, 'riwayatStok']);
        Route::get('produk', [ProdukController::class, 'index']);
        Route::post('produk', [ProdukController::class, 'simpan']);
        Route::get('produk/{produk}', [ProdukController::class, 'tampil'])->whereNumber('produk');
        Route::match(['put', 'patch'], 'produk/{produk}', [ProdukController::class, 'ubah'])->whereNumber('produk');
        Route::delete('produk/{produk}', [ProdukController::class, 'hapus'])->whereNumber('produk');
        Route::post('pergerakan-stok', [PergerakanStokController::class, 'simpan']);

        // --- Penjualan ---
        Route::get('penjualan', [PenjualanController::class, 'index']);
        Route::post('penjualan', [PenjualanController::class, 'simpan']);
        Route::get('penjualan/{penjualan}', [PenjualanController::class, 'tampil']);
        Route::post('penjualan/{penjualan}/bayar', [PenjualanController::class, 'bayar']);
        Route::get('penjualan/{penjualan}/nota', [PenjualanController::class, 'nota']);

        // --- Keuangan ---
        Route::get('keuangan/ringkasan', [KeuanganController::class, 'ringkasan']);
        Route::get('keuangan/laba-rugi', [KeuanganController::class, 'labaRugi']);
        Route::get('keuangan', [KeuanganController::class, 'index']);
        Route::post('keuangan', [KeuanganController::class, 'simpan']);

        // --- Pembelian bahan baku ---
        Route::get('pembelian', [PembelianController::class, 'index']);
        Route::post('pembelian', [PembelianController::class, 'simpan']);

        // --- Pemasok ---
        Route::get('pemasok', [PemasokController::class, 'index']);
        Route::post('pemasok', [PemasokController::class, 'simpan']);
        Route::get('pemasok/{pemasok}', [PemasokController::class, 'tampil'])->whereNumber('pemasok');
        Route::match(['put', 'patch'], 'pemasok/{pemasok}', [PemasokController::class, 'ubah'])->whereNumber('pemasok');
        Route::delete('pemasok/{pemasok}', [PemasokController::class, 'hapus'])->whereNumber('pemasok');

        // --- Pelanggan ---
        Route::get('pelanggan', [PelangganController::class, 'index']);
        Route::post('pelanggan', [PelangganController::class, 'simpan']);
        Route::get('pelanggan/{pelanggan}', [PelangganController::class, 'tampil'])->whereNumber('pelanggan');
        Route::match(['put', 'patch'], 'pelanggan/{pelanggan}', [PelangganController::class, 'ubah'])->whereNumber('pelanggan');
        Route::delete('pelanggan/{pelanggan}', [PelangganController::class, 'hapus'])->whereNumber('pelanggan');

        // --- Laporan (jenis: penjualan, pengeluaran, laba-rugi, stok) ---
        Route::get('laporan/{jenis}', [LaporanController::class, 'tampil']);
        Route::get('laporan/{jenis}/ekspor', [LaporanController::class, 'ekspor']);

        // --- Profil usaha ---
        Route::get('profil-usaha', [ProfilUsahaController::class, 'tampil']);
        Route::put('profil-usaha', [ProfilUsahaController::class, 'ubah']);
        Route::post('profil-usaha/logo', [ProfilUsahaController::class, 'unggahLogo']);
    });
});
