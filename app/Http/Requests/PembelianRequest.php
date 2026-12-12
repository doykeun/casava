<?php

namespace App\Http\Requests;

/**
 * Validasi untuk mencatat pembelian bahan baku dari pemasok.
 */
class PembelianRequest extends DasarRequest
{
    public function rules(): array
    {
        return [
            'pemasok_id' => ['nullable', 'exists:pemasok,id'],
            'nomor_faktur' => ['nullable', 'string', 'max:50'],
            'tanggal' => ['required', 'date'],
            'nama_bahan' => ['required', 'string', 'max:150'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'satuan' => ['nullable', 'string', 'max:20'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'pemasok_id.exists' => 'Pemasok yang dipilih tidak ditemukan.',
            'tanggal.required' => 'Tanggal pembelian wajib diisi.',
            'nama_bahan.required' => 'Nama bahan wajib diisi.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.gt' => 'Jumlah harus lebih dari nol.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'harga_satuan.min' => 'Harga satuan tidak boleh negatif.',
        ];
    }

    public function attributes(): array
    {
        return [
            'pemasok_id' => 'pemasok',
            'nomor_faktur' => 'nomor faktur',
            'tanggal' => 'tanggal',
            'nama_bahan' => 'nama bahan',
            'jumlah' => 'jumlah',
            'satuan' => 'satuan',
            'harga_satuan' => 'harga satuan',
            'catatan' => 'catatan',
        ];
    }
}
