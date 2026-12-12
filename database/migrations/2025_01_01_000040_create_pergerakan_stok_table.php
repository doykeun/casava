<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "pergerakan_stok": catatan setiap keluar-masuk stok produk.
 * Tabel ini menjadi "buku riwayat" agar perubahan stok dapat ditelusuri.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pergerakan_stok', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->decimal('jumlah', 12, 2);
            $table->decimal('stok_sebelum', 12, 2)->default(0);
            $table->decimal('stok_sesudah', 12, 2)->default(0);
            $table->text('keterangan')->nullable();
            // Kolom referensi (polymorphic): menunjuk ke sumber, mis. Penjualan atau Pembelian.
            $table->nullableMorphs('referensi');
            $table->date('tanggal');
            $table->foreignId('pengguna_id')->nullable()
                ->constrained('pengguna')->nullOnDelete();
            $table->timestamps();

            $table->index(['tanggal', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pergerakan_stok');
    }
};
