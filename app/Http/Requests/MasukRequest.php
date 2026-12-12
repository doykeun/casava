<?php

namespace App\Http\Requests;

/**
 * Validasi untuk permintaan masuk (login).
 */
class MasukRequest extends DasarRequest
{
    public function rules(): array
    {
        return [
            // Kolom "email" boleh diisi alamat email ATAU username.
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return [
            'email' => 'email atau username',
            'password' => 'kata sandi',
        ];
    }
}
