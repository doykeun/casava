<?php

namespace App\Http\Requests;

/**
 * Validasi untuk membuat penjualan baru (nota beserta rincian barangnya).
 */
class PenjualanRequest extends DasarRequest
{
    public function rules(): array
    {
        return [
            'pelanggan_id' => ['nullable', 'exists:pelanggan,id'],
            'tanggal' => ['nullable', 'date'],
            'metode_pembayaran' => ['required', 'in:tunai,transfer,tempo'],
            'diskon' => ['nullable', 'numeric', 'min:0'],
            // Dipakai untuk metode tempo (boleh dibayar sebagian).
            'jumlah_dibayar' => ['nullable', 'numeric', 'min:0'],
            'jatuh_tempo' => ['nullable', 'date', 'after_or_equal:tanggal'],
            'catatan' => ['nullable', 'string', 'max:500'],

            // Daftar barang yang dijual (minimal 1 baris).
            'item' => ['required', 'array', 'min:1'],
            'item.*.produk_id' => ['required', 'exists:produk,id'],
            'item.*.jumlah' => ['required', 'numeric', 'gt:0'],
            'item.*.harga_satuan' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'pelanggan_id.exists' => 'Pelanggan yang dipilih tidak ditemukan.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran harus tunai, transfer, atau tempo.',
            'diskon.min' => 'Diskon tidak boleh negatif.',
            'jumlah_dibayar.min' => 'Jumlah dibayar tidak boleh negatif.',
            'jatuh_tempo.after_or_equal' => 'Jatuh tempo tidak boleh sebelum tanggal transaksi.',
            'item.required' => 'Minimal satu barang harus ditambahkan.',
            'item.array' => 'Daftar barang tidak valid.',
            'item.min' => 'Minimal satu barang harus ditambahkan.',
            'item.*.produk_id.required' => 'Produk pada baris barang wajib dipilih.',
            'item.*.produk_id.exists' => 'Ada produk pada baris barang yang tidak ditemukan.',
            'item.*.jumlah.required' => 'Jumlah barang wajib diisi.',
            'item.*.jumlah.gt' => 'Jumlah barang harus lebih dari nol.',
            'item.*.harga_satuan.min' => 'Harga satuan tidak boleh negatif.',
        ];
    }

    public function attributes(): array
    {
        return [
            'pelanggan_id' => 'pelanggan',
            'tanggal' => 'tanggal',
            'metode_pembayaran' => 'metode pembayaran',
            'diskon' => 'diskon',
            'jumlah_dibayar' => 'jumlah dibayar',
            'jatuh_tempo' => 'jatuh tempo',
            'catatan' => 'catatan',
        ];
    }
}
