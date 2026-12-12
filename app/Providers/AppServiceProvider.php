<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Tempat mendaftarkan layanan (service) ke dalam aplikasi.
     */
    public function register(): void
    {
        //
    }

    /**
     * Dijalankan saat aplikasi mulai (boot).
     */
    public function boot(): void
    {
        // Menetapkan bahasa tanggal ke Indonesia, supaya penulisan tanggal
        // seperti "18 Mei 2025" bisa dipakai di laporan dan nota.
        Carbon::setLocale(config('app.locale', 'id'));

        // PEMBATAS LOGIN:
        // Maksimal 6 kali percobaan per menit untuk setiap kombinasi email + alamat IP.
        // Berguna supaya akun tidak mudah dibobol dengan mencoba banyak kata sandi.
        RateLimiter::for('login', function (Request $request) {
            $kunci = (string) $request->input('email').'|'.$request->ip();

            return Limit::perMinute(6)->by($kunci)->response(function () {
                return response()->json([
                    'success' => false,
                    'message' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam satu menit.',
                ], 429);
            });
        });

        // PEMBATAS API UMUM:
        // Maksimal 120 permintaan per menit per pengguna (atau per IP bila belum login).
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });
    }
}
