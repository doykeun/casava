<?php

namespace App\Http\Requests;

/**
 * Validasi untuk mengunggah logo usaha.
 */
class UnggahLogoRequest extends DasarRequest
{
    public function rules(): array
    {
        return [
            'logo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'logo.required' => 'Berkas logo wajib dipilih.',
            'logo.image' => 'Berkas logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'logo' => 'logo',
        ];
    }
}
