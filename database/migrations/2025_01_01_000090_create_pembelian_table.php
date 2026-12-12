<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "pembelian": pembelian bahan baku dari pemasok.
 * Setiap pembelian otomatis tercatat sebagai pengeluaran di tabel keuangan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemasok_id')->nullable()
                ->constrained('pemasok')->nullOnDelete();
            $table->string('nomor_faktur', 50)->nullable();
            $table->date('tanggal');
            $table->string('nama_bahan', 150);           // contoh: Singkong, Minyak Goreng
            $table->decimal('jumlah', 12, 2);
            $table->string('satuan', 20)->default('kg');
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);  // dihitung otomatis: jumlah x harga_satuan
            $table->text('catatan')->nullable();
            $table->foreignId('pengguna_id')->nullable()
                ->constrained('pengguna')->nullOnDelete();
            $table->timestamps();

            $table->index(['tanggal', 'nama_bahan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
