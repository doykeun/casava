<?php

namespace App\Http\Requests;

/**
 * Validasi untuk pembayaran (pelunasan/cicilan) nota tempo.
 */
class BayarPenjualanRequest extends DasarRequest
{
    public function rules(): array
    {
        return [
            'jumlah' => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'jumlah.required' => 'Jumlah pembayaran wajib diisi.',
            'jumlah.gt' => 'Jumlah pembayaran harus lebih dari nol.',
        ];
    }

    public function attributes(): array
    {
        return [
            'jumlah' => 'jumlah pembayaran',
        ];
    }
}
