<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "penjualan": kepala transaksi penjualan (data nota).
 * Rincian barangnya disimpan terpisah di tabel "detail_penjualan".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_nota', 30)->unique();   // contoh: INV-0001
            $table->foreignId('pelanggan_id')->nullable()
                ->constrained('pelanggan')->nullOnDelete();
            $table->date('tanggal');
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'tempo'])->default('tunai');
            $table->enum('status', ['lunas', 'sebagian', 'belum_lunas'])->default('lunas');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('diskon', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('jumlah_dibayar', 15, 2)->default(0);
            $table->decimal('sisa_tagihan', 15, 2)->default(0);  // piutang (untuk tempo)
            $table->date('jatuh_tempo')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('pengguna_id')->nullable()
                ->constrained('pengguna')->nullOnDelete();
            $table->timestamps();

            $table->index(['tanggal', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
