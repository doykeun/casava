<?php

namespace App\Http\Requests;

/**
 * Validasi untuk mencatat pergerakan stok manual (masuk/keluar).
 */
class PergerakanStokRequest extends DasarRequest
{
    public function rules(): array
    {
        return [
            'produk_id' => ['required', 'exists:produk,id'],
            'jenis' => ['required', 'in:masuk,keluar'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'tanggal' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'produk_id.required' => 'Produk wajib dipilih.',
            'produk_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'jenis.required' => 'Jenis pergerakan wajib dipilih.',
            'jenis.in' => 'Jenis pergerakan harus "masuk" atau "keluar".',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.gt' => 'Jumlah harus lebih dari nol.',
            'tanggal.date' => 'Format tanggal tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'produk_id' => 'produk',
            'jenis' => 'jenis pergerakan',
            'jumlah' => 'jumlah',
            'keterangan' => 'keterangan',
            'tanggal' => 'tanggal',
        ];
    }
}
