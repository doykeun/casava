<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\AkunRequest;
use App\Http\Requests\MasukRequest;
use App\Http\Resources\PenggunaResource;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Mengurus masuk (login), keluar, dan data akun pengguna.
 */
class MasukController extends Controller
{
    /**
     * MASUK (login).
     * Memeriksa email/username + kata sandi, lalu memberikan token Bearer.
     */
    public function masuk(MasukRequest $request)
    {
        $data = $request->validated();

        // Kolom "email" boleh berisi email atau username.
        $pengguna = Pengguna::where('email', $data['email'])
            ->orWhere('username', $data['email'])
            ->first();

        // Pesan dibuat sama untuk keduanya supaya tidak membocorkan mana yang salah.
        if (! $pengguna || ! Hash::check($data['password'], $pengguna->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email/username atau kata sandi salah.'],
            ]);
        }

        // Hapus token lama agar tidak menumpuk, lalu buat token baru.
        $pengguna->tokens()->delete();
        $token = $pengguna->createToken('android')->plainTextToken;

        return $this->sukses([
            'token' => $token,
            'pengguna' => new PenggunaResource($pengguna),
        ], 'Berhasil masuk.');
    }

    /**
     * KELUAR (logout): menghapus token yang sedang dipakai.
     */
    public function keluar(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->sukses(null, 'Berhasil keluar.');
    }

    /**
     * Data pengguna yang sedang masuk.
     */
    public function saya(Request $request)
    {
        return $this->sukses(new PenggunaResource($request->user()), 'Data pengguna berhasil diambil.');
    }

    /**
     * Mengubah data akun (nama, email, username, atau kata sandi).
     */
    public function ubahAkun(AkunRequest $request)
    {
        $data = $request->validated();
        $pengguna = $request->user();

        // Bila mengganti kata sandi, periksa dulu kata sandi lama.
        if (isset($data['password'])) {
            if (! Hash::check($data['password_lama'] ?? '', $pengguna->password)) {
                throw ValidationException::withMessages([
                    'password_lama' => ['Kata sandi lama tidak sesuai.'],
                ]);
            }

            $pengguna->password = $data['password'];
        }

        $pengguna->fill([
            ...array_filter([
                'nama' => $data['nama'] ?? null,
                'email' => $data['email'] ?? null,
                'username' => $data['username'] ?? null,
            ], fn ($nilai) => $nilai !== null),
        ]);

        $pengguna->save();

        return $this->sukses(new PenggunaResource($pengguna), 'Data akun berhasil diperbarui.');
    }
}
