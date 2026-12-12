<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

/**
 * Validasi untuk menambah atau mengubah produk.
 */
class ProdukRequest extends DasarRequest
{
    public function rules(): array
    {
        // Saat mengubah produk, kode milik produk itu sendiri boleh dipakai lagi.
        $idProduk = $this->route('produk')?->id;

        return [
            'kode' => [
                'required', 'string', 'max:50',
                Rule::unique('produk', 'kode')->ignore($idProduk),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'kategori_id' => ['nullable', 'exists:kategori,id'],
            'satuan' => ['required', 'string', 'max:20'],
            'harga_modal' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            // Stok awal hanya dipakai saat menambah produk baru.
            'stok_saat_ini' => ['nullable', 'numeric', 'min:0'],
            'stok_minimum' => ['nullable', 'numeric', 'min:0'],
            'aktif' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode produk wajib diisi.',
            'kode.unique' => 'Kode produk sudah dipakai produk lain.',
            'nama.required' => 'Nama produk wajib diisi.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'satuan.required' => 'Satuan wajib diisi (misalnya kg, pcs, bungkus).',
            'harga_modal.required' => 'Harga modal wajib diisi.',
            'harga_modal.min' => 'Harga modal tidak boleh negatif.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.min' => 'Harga jual tidak boleh negatif.',
            'stok_saat_ini.min' => 'Stok tidak boleh negatif.',
            'stok_minimum.min' => 'Stok minimum tidak boleh negatif.',
        ];
    }

    public function attributes(): array
    {
        return [
            'kode' => 'kode produk',
            'nama' => 'nama produk',
            'kategori_id' => 'kategori',
            'satuan' => 'satuan',
            'harga_modal' => 'harga modal',
            'harga_jual' => 'harga jual',
            'stok_saat_ini' => 'stok saat ini',
            'stok_minimum' => 'stok minimum',
        ];
    }
}
