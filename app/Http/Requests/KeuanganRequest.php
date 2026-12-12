<?php

namespace App\Http\Requests;

/**
 * Validasi untuk mencatat transaksi keuangan manual (pemasukan/pengeluaran).
 */
class KeuanganRequest extends DasarRequest
{
    public function rules(): array
    {
        return [
            'jenis' => ['required', 'in:pemasukan,pengeluaran'],
            'kategori' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'tanggal' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis.required' => 'Jenis transaksi wajib dipilih.',
            'jenis.in' => 'Jenis transaksi harus "pemasukan" atau "pengeluaran".',
            'kategori.required' => 'Kategori wajib diisi.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.gt' => 'Jumlah harus lebih dari nol.',
            'tanggal.date' => 'Format tanggal tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'jenis' => 'jenis transaksi',
            'kategori' => 'kategori',
            'jumlah' => 'jumlah',
            'tanggal' => 'tanggal',
            'keterangan' => 'keterangan',
        ];
    }
}
