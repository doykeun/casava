<?php

namespace App\Http\Requests;

/**
 * Validasi untuk menambah atau mengubah data pemasok.
 */
class PemasokRequest extends DasarRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'nama_kontak' => ['nullable', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama pemasok wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama pemasok',
            'nama_kontak' => 'nama kontak',
            'telepon' => 'telepon',
            'email' => 'email',
            'alamat' => 'alamat',
            'catatan' => 'catatan',
        ];
    }
}
