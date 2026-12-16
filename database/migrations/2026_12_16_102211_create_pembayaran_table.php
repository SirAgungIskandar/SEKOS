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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemesanan_id')->constrained('pemesanan')->cascadeOnDelete();
            $table->string('periode_bulan', 20); // contoh: 2026-12
            $table->unsignedInteger('nominal');
            $table->date('tanggal_bayar')->nullable();
            $table->string('metode_bayar', 30)->nullable(); // contoh: transfer, tunai, qris
            $table->enum('status', ['belum_lunas', 'menunggu_konfirmasi', 'lunas'])->default('belum_lunas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
