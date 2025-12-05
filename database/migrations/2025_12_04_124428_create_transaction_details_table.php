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
        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            // Hapus detail kalau transaksi induk dihapus (cascade)
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->integer('jumlah_beli'); // Qty barang
            $table->integer('harga_saat_beli'); // Simpan harga saat transaksi (jaga-jaga kalau harga barang naik besoknya)
            $table->integer('subtotal'); // jumlah_beli * harga_saat_beli
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};
