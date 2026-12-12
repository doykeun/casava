<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

/**
 * Validasi untuk mengubah data akun pengguna yang sedang masuk.
 */
class AkunRequest extends DasarRequest
{
    public function rules(): array
    {
        // ID pengguna yang sedang masuk, dipakai agar email/username sendiri diizinkan.
        $idPengguna = $this->user()?->id;

        return [
            'nama' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => [
                'sometimes', 'required', 'email', 'max:150',
                Rule::unique('pengguna', 'email')->ignore($idPengguna),
            ],
            'username' => [
                'sometimes', 'required', 'string', 'max:50',
                Rule::unique('pengguna', 'username')->ignore($idPengguna),
            ],
            // Bila ingin ganti kata sandi, wajib menyertakan kata sandi lama.
            'password_lama' => ['required_with:password', 'string'],
            'password' => ['sometimes', 'required', 'string', 'min:6', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'username.unique' => 'Username ini sudah dipakai akun lain.',
            'password_lama.required_with' => 'Kata sandi lama wajib diisi bila ingin mengganti kata sandi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama',
            'email' => 'email',
            'username' => 'username',
            'password_lama' => 'kata sandi lama',
            'password' => 'kata sandi baru',
        ];
    }
}
