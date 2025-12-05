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
        Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->string('no_transaksi'); // Contoh: TRX-20251204-001
                $table->foreignId('user_id')->constrained('users'); // Siapa kasir yang input
                $table->integer('total_bayar'); // Total belanjaan
                $table->integer('bayar')->nullable(); // Uang yang dikasih pembeli
                $table->integer('kembalian')->nullable(); // Uang kembalian
                $table->date('tanggal'); // Biar gampang filter laporan per tanggal
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
