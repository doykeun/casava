<?php

namespace App\Services;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

/**
 * Mengurus proses penjualan: pembuatan nota, pengurangan stok,
 * dan pencatatan pemasukan ke keuangan.
 */
class LayananPenjualan
{
    public function __construct(
        private LayananNomorNota $nomorNota,
        private LayananStok $stok,
        private LayananKeuangan $keuangan,
    ) {
    }

    /**
     * Menyimpan penjualan baru.
     * Seluruh proses dibungkus transaksi database: bila satu langkah gagal,
     * semua perubahan dibatalkan agar data tidak setengah-setengah.
     */
    public function simpan(array $data, int $penggunaId): Penjualan
    {
        return DB::transaction(function () use ($data, $penggunaId) {
            $subtotal = 0.0;
            $rincian = [];

            // 1) Periksa setiap barang: stok harus cukup.
            foreach ($data['item'] as $baris) {
                $produk = Produk::findOrFail($baris['produk_id']);
                $jumlah = (float) $baris['jumlah'];

                if ($jumlah <= 0) {
                    throw new \RuntimeException('Jumlah barang harus lebih dari nol.');
                }

                if ($jumlah > (float) $produk->stok_saat_ini) {
                    throw new \RuntimeException(
                        "Stok {$produk->nama} tidak cukup. Tersedia {$produk->stok_saat_ini}, diminta {$jumlah}."
                    );
                }

                // Harga boleh dikirim manual; bila tidak, pakai harga jual produk.
                $harga = isset($baris['harga_satuan'])
                    ? (float) $baris['harga_satuan']
                    : (float) $produk->harga_jual;

                $totalBaris = round($harga * $jumlah, 2);
                $subtotal += $totalBaris;

                $rincian[] = [
                    'produk' => $produk,
                    'nama_produk' => $produk->nama,
                    'harga_satuan' => $harga,
                    'jumlah' => $jumlah,
                    'subtotal' => $totalBaris,
                ];
            }

            $diskon = (float) ($data['diskon'] ?? 0);
            $total = max(0, $subtotal - $diskon);
            $metode = $data['metode_pembayaran'];

            // 2) Tentukan status pembayaran.
            if (in_array($metode, ['tunai', 'transfer'], true)) {
                // Tunai/Transfer langsung lunas.
                $dibayar = $total;
                $status = 'lunas';
            } else {
                // Tempo: boleh belum dibayar atau dicicil sebagian.
                $dibayar = min((float) ($data['jumlah_dibayar'] ?? 0), $total);
                $status = $dibayar >= $total
                    ? 'lunas'
                    : ($dibayar > 0 ? 'sebagian' : 'belum_lunas');
            }

            // 3) Simpan nota penjualan.
            $penjualan = Penjualan::create([
                'nomor_nota' => $this->nomorNota->berikutnya(),
                'pelanggan_id' => $data['pelanggan_id'] ?? null,
                'tanggal' => $data['tanggal'] ?? now()->toDateString(),
                'metode_pembayaran' => $metode,
                'status' => $status,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'total' => $total,
                'jumlah_dibayar' => $dibayar,
                'sisa_tagihan' => round($total - $dibayar, 2),
                'jatuh_tempo' => $data['jatuh_tempo'] ?? null,
                'catatan' => $data['catatan'] ?? null,
                'pengguna_id' => $penggunaId,
            ]);

            // 4) Simpan rincian barang + kurangi stok.
            foreach ($rincian as $r) {
                $penjualan->detail()->create([
                    'produk_id' => $r['produk']->id,
                    'nama_produk' => $r['nama_produk'],
                    'harga_satuan' => $r['harga_satuan'],
                    'jumlah' => $r['jumlah'],
                    'subtotal' => $r['subtotal'],
                ]);

                $this->stok->terapkan(
                    produk: $r['produk'],
                    jenis: 'keluar',
                    jumlah: $r['jumlah'],
                    keterangan: 'Penjualan '.$penjualan->nomor_nota,
                    referensi: $penjualan,
                    penggunaId: $penggunaId,
                );
            }

            // 5) Catat pemasukan bila ada uang yang diterima.
            if ($dibayar > 0) {
                $this->keuangan->catatPemasukanPenjualan($penjualan, $dibayar, $penggunaId);
            }

            return $penjualan->load('pelanggan', 'detail');
        });
    }

    /**
     * Membayar / mencicil nota tempo.
     */
    public function bayar(Penjualan $penjualan, float $jumlah, int $penggunaId): Penjualan
    {
        return DB::transaction(function () use ($penjualan, $jumlah, $penggunaId) {
            if ($penjualan->status === 'lunas') {
                throw new \RuntimeException('Nota ini sudah lunas.');
            }

            if ($jumlah <= 0) {
                throw new \RuntimeException('Jumlah pembayaran harus lebih dari nol.');
            }

            $dibayarBaru = min((float) $penjualan->jumlah_dibayar + $jumlah, (float) $penjualan->total);
            $sisa = round((float) $penjualan->total - $dibayarBaru, 2);

            $penjualan->update([
                'jumlah_dibayar' => $dibayarBaru,
                'sisa_tagihan' => $sisa,
                'status' => $sisa <= 0 ? 'lunas' : 'sebagian',
            ]);

            // Catat pemasukan dari uang cicilan/piutang yang diterima.
            $this->keuangan->catatPemasukanPenjualan($penjualan, $jumlah, $penggunaId);

            return $penjualan->fresh(['pelanggan', 'detail']);
        });
    }
}
