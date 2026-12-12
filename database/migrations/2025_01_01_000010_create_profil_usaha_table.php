<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "profil_usaha": identitas pabrik (dipakai di header laporan dan nota).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_usaha', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha', 150);
            $table->string('nama_pemilik', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('npwp', 50)->nullable();
            // Lokasi/URL logo yang ditampilkan di laporan.
            $table->string('logo')->nullable();
            // Kalimat penutup yang tercetak di bagian bawah nota.
            $table->text('catatan_nota')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_usaha');
    }
};
