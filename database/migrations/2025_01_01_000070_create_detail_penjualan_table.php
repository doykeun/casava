<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "detail_penjualan": rincian barang pada setiap nota penjualan.
 * Nama dan harga produk DISALIN agar nota lama tetap benar
 * meskipun nama/harga produk berubah di kemudian hari.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penjualan_id')->constrained('penjualan')->cascadeOnDelete();
            $table->foreignId('produk_id')->nullable()
                ->constrained('produk')->nullOnDelete();
            $table->string('nama_produk', 150);
            $table->decimal('harga_satuan', 15, 2)->default(0);
            $table->decimal('jumlah', 12, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan');
    }
};
