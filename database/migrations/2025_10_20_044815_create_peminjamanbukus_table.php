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
        Schema::create('peminjamanbukus', function (Blueprint $table) {
            $table->id();
            $table->string('nomor')->unique();
            $table->string('nama_peminjam');
            $table->string('nama_buku');
            $table->string('gambar_buku')->nullable();
            $table->integer('jumlah_buku');
            $table->enum('status_buku', ['diproses', 'dipinjam', 'dikembalikan'])->default('diproses');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamanbukus');
    }
};
