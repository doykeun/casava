<?php

namespace App\Http\Requests;

/**
 * Validasi untuk mengubah profil usaha (identitas pabrik).
 */
class ProfilUsahaRequest extends DasarRequest
{
    public function rules(): array
    {
        return [
            'nama_usaha' => ['required', 'string', 'max:150'],
            'nama_pemilik' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'npwp' => ['nullable', 'string', 'max:50'],
            'catatan_nota' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_usaha.required' => 'Nama usaha wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_usaha' => 'nama usaha',
            'nama_pemilik' => 'nama pemilik',
            'alamat' => 'alamat',
            'telepon' => 'telepon',
            'email' => 'email',
            'npwp' => 'NPWP',
            'catatan_nota' => 'catatan nota',
        ];
    }
}
