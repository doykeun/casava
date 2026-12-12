<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "produk": daftar barang yang dijual pabrik.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();          // contoh: KSO-250
            $table->string('nama', 150);
            $table->foreignId('kategori_id')->nullable()
                ->constrained('kategori')->nullOnDelete();
            $table->string('satuan', 20)->default('bungkus');
            $table->decimal('harga_modal', 15, 2)->default(0);   // harga pokok
            $table->decimal('harga_jual', 15, 2)->default(0);
            $table->decimal('stok_saat_ini', 12, 2)->default(0);
            $table->decimal('stok_minimum', 12, 2)->default(0);  // batas peringatan menipis
            $table->string('gambar')->nullable();
            $table->boolean('aktif')->default(true);
            // Soft delete: produk "dihapus" tidak benar-benar dibuang agar riwayat tetap utuh.
            $table->softDeletes();
            $table->timestamps();

            $table->index(['kategori_id', 'aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
