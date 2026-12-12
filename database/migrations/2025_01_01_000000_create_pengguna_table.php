<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "pengguna": akun yang dapat masuk ke aplikasi CASAVA.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email', 150)->unique();
            $table->string('username', 50)->unique();
            $table->string('password');
            // Peran menentukan hak akses (mis. admin bisa mengelola semuanya).
            $table->enum('peran', ['admin', 'pemilik', 'kasir'])->default('admin');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
