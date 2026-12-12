<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "transaksi_keuangan": catatan pemasukan dan pengeluaran.
 * Sebagian data di sini dibuat OTOMATIS oleh sistem (mis. dari penjualan/pembelian),
 * sebagian lagi dicatat manual oleh pengguna.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_keuangan', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['pemasukan', 'pengeluaran']);
            $table->string('kategori', 50);                // contoh: Penjualan, Bahan Baku, Gaji
            $table->decimal('jumlah', 15, 2);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            // Menunjuk ke sumber otomatis (mis. Penjualan/Pembelian); boleh kosong untuk catatan manual.
            $table->nullableMorphs('referensi');
            $table->foreignId('pengguna_id')->nullable()
                ->constrained('pengguna')->nullOnDelete();
            $table->timestamps();

            $table->index(['tanggal', 'jenis', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_keuangan');
    }
};
