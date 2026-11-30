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
        Schema::create('transaksi_buku', function (Blueprint $table) {
            $table->id();
            $table->string('nama_buku');
            $table->dateTime('tanggal_transaksi');
            $table->integer('total_harga');
            $table->string('status', 50);
            $table->foreignId('id_user')->constrained('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_buku');
    }
};