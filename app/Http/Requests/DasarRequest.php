<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

/**
 * Kelas dasar untuk semua permintaan (Form Request) di aplikasi CASAVA.
 *
 * Fungsinya menyatukan dua hal agar tidak ditulis berulang di setiap request:
 * 1. Semua permintaan boleh dijalankan (izin diatur lewat token Sanctum).
 * 2. Pesan balasan saat validasi gagal dibuat berbahasa Indonesia.
 */
abstract class DasarRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh menjalankan permintaan ini.
     * Karena keamanan sudah dijaga middleware "auth:sanctum", di sini cukup true.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mengubah pesan saat validasi gagal menjadi Bahasa Indonesia
     * dengan bentuk balasan JSON yang seragam.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new ValidationException($validator, response()->json([
            'success' => false,
            'message' => 'Data yang dikirim belum lengkap atau tidak sesuai. Silakan periksa kembali.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
