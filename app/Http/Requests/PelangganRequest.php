<?php

namespace App\Http\Requests;

/**
 * Validasi untuk menambah atau mengubah data pelanggan.
 */
class PelangganRequest extends DasarRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['nullable', 'in:umum,reseller'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'jenis.in' => 'Jenis pelanggan harus "umum" atau "reseller".',
            'email.email' => 'Format email tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama pelanggan',
            'jenis' => 'jenis pelanggan',
            'telepon' => 'telepon',
            'email' => 'email',
            'alamat' => 'alamat',
            'catatan' => 'catatan',
        ];
    }
}
