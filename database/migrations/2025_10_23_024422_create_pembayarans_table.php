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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel 'transaksis'
            $table->bigInteger('transaksi_id')->unsigned();
            $table->foreign('transaksi_id')->references('id')->on('transaksis')->onDelete('cascade');

            // Kolom metode pembayaran
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'qris'])->default('tunai');

            // Kolom total_harga (Harga sebelum diskon/pembayaran)
            $table->decimal('total_harga', 20, 2)->default(0); 
            
            // Kolom diskon
            $table->decimal('diskon', 20, 2)->default(0);
            
            // Kolom total_bayar (Jumlah uang yang dibayarkan oleh customer)
            $table->decimal('total_bayar', 20, 2); 
            
            // Kolom jumlah_bayar (Total setelah diskon)
            $table->decimal('jumlah_bayar', 20, 2)->default(0); 
            
            // Kolom kembalian
            $table->decimal('kembalian', 20, 2)->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};