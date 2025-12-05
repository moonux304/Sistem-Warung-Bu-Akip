<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique()->nullable(); // Opsional, kalau ada scan barcode
            $table->string('nama_barang');
            $table->string('kategori'); // Sembako/Kelontong
            $table->integer('harga_beli'); // Penting untuk hitung Laba (Profit)
            $table->integer('harga_jual'); // Harga ke pelanggan
            $table->integer('stok'); // Stok yang akan berkurang saat transaksi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
