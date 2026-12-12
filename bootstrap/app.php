<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    // Daftar rute: web (halaman), api (JSON), console (perintah artisan).
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Setiap permintaan ke API dipaksa menerima balasan JSON.
        $middleware->api(prepend: [
            \App\Http\Middleware\PaksaJson::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Semua error diubah menjadi balasan JSON yang seragam dan berbahasa Indonesia.
        $exceptions->render(function (Throwable $e, Request $request) {
            // Untuk halaman web biasa, biarkan alur bawaan (bukan JSON).
            if (! $request->is('api/*') && ! $request->expectsJson()) {
                return null;
            }

            $status = 500;
            $pesan = 'Terjadi kesalahan pada server. Silakan coba lagi.';
            $errors = null;

            if ($e instanceof ValidationException) {
                $status = 422;
                $pesan = $e->getMessage();
                $errors = $e->errors();
            } elseif ($e instanceof AuthenticationException) {
                $status = 401;
                $pesan = 'Anda belum masuk. Silakan login terlebih dahulu.';
            } elseif ($e instanceof AuthorizationException) {
                $status = 403;
                $pesan = 'Anda tidak memiliki izin untuk tindakan ini.';
            } elseif ($e instanceof ModelNotFoundException || $e instanceof NotFoundHttpException) {
                $status = 404;
                $pesan = 'Data yang diminta tidak ditemukan.';
            } elseif ($e instanceof ThrottleRequestsException) {
                $status = 429;
                $pesan = 'Terlalu banyak permintaan. Silakan coba lagi nanti.';
            } elseif ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();
                $pesan = $e->getMessage() ?: 'Permintaan tidak dapat diproses.';
            }

            $balasan = [
                'success' => false,
                'message' => $pesan,
            ];

            if ($errors !== null) {
                $balasan['errors'] = $errors;
            }

            // Saat mode debug, sertakan informasi tambahan agar mudah dilacak.
            if (config('app.debug') && $status === 500) {
                $balasan['debug'] = [
                    'exception' => get_class($e),
                    'detail' => $e->getMessage(),
                ];
            }

            return response()->json($balasan, $status);
        });
    })->create();
