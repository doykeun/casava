<?php

namespace App\Services;

use App\Models\PergerakanStok;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Mengurus semua perubahan stok produk.
 * Setiap perubahan WAJIB lewat sini agar stok dan riwayatnya selalu selaras.
 */
class LayananStok
{
    /**
     * Mencatat pergerakan stok manual (dari endpoint POST /pergerakan-stok).
     */
    public function catat(array $data, int $penggunaId): PergerakanStok
    {
        return DB::transaction(function () use ($data, $penggunaId) {
            $produk = Produk::findOrFail($data['produk_id']);

            return $this->terapkan(
                produk: $produk,
                jenis: $data['jenis'],
                jumlah: (float) $data['jumlah'],
                keterangan: $data['keterangan'] ?? null,
                referensi: null,
                penggunaId: $penggunaId,
                tanggal: $data['tanggal'] ?? null,
            );
        });
    }

    /**
     * Mengubah stok produk, lalu mencatat pergerakannya.
     *
     * @param  string  $jenis  "masuk" (tambah stok) atau "keluar" (kurangi stok).
     * @param  Model|null  $referensi  Sumber perubahan (mis. Penjualan/Pembelian).
     *
     * @throws \RuntimeException  Bila stok tidak mencukupi.
     */
    public function terapkan(
        Produk $produk,
        string $jenis,
        float $jumlah,
        ?string $keterangan,
        ?Model $referensi,
        int $penggunaId,
        ?string $tanggal = null,
    ): PergerakanStok {
        if ($jumlah <= 0) {
            throw new \RuntimeException('Jumlah stok harus lebih dari nol.');
        }

        $sebelum = (float) $produk->stok_saat_ini;

        // Tolak bila stok tidak cukup untuk dikurangi.
        if ($jenis === 'keluar' && $jumlah > $sebelum) {
            throw new \RuntimeException(
                "Stok {$produk->nama} tidak cukup. Tersedia {$sebelum}, diminta {$jumlah}."
            );
        }

        $sesudah = $jenis === 'masuk' ? $sebelum + $jumlah : $sebelum - $jumlah;

        // 1) Perbarui stok produk.
        $produk->update(['stok_saat_ini' => $sesudah]);

        // 2) Simpan riwayat pergerakan.
        $pergerakan = new PergerakanStok([
            'produk_id' => $produk->id,
            'jenis' => $jenis,
            'jumlah' => $jumlah,
            'stok_sebelum' => $sebelum,
            'stok_sesudah' => $sesudah,
            'keterangan' => $keterangan,
            'tanggal' => $tanggal ?? now()->toDateString(),
            'pengguna_id' => $penggunaId,
        ]);

        if ($referensi !== null) {
            $pergerakan->referensi()->associate($referensi);
        }

        $pergerakan->save();

        return $pergerakan;
    }

    /**
     * Riwayat pergerakan stok sebuah produk (terbaru lebih dahulu).
     */
    public function riwayat(Produk $produk, int $batas = 50)
    {
        return $produk->pergerakanStok()
            ->with('pengguna:id,nama')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit($batas)
            ->get();
    }
}
