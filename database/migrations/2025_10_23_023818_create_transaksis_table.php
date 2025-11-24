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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_customer');
            $table->integer('nomor_meja');
            // Menambah kolom tgl_transaksi dengan presisi 0 (tanpa milidetik)
            $table->dateTime('tgl_transaksi', precision: 0); 
            // Menambah kolom status dengan nilai ENUM dan default 'dalam antrian'
            $table->enum('status', ['dalam antrian', 'menunggu pembayaran', 'terbayar', 'pembuatan', 'pengantaran', 'selesai'])->default('dalam antrian');
            // Menambah kolom foreign key user_id yang merujuk ke tabel users
            $table->bigInteger('user_id')->unsigned(); 
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};