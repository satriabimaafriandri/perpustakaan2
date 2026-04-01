<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('PeminjamanID');
            // Gunakan unsignedBigInteger agar cocok dengan ID default Laravel
            $table->unsignedBigInteger('UserID'); 
            $table->unsignedBigInteger('BukuID');
            $table->date('TanggalPeminjaman');
            $table->date('TanggalPengembalian');
            $table->string('StatusPeminjaman');
            $table->timestamps();

            // Relasi (Opsional tapi bagus untuk data integrity)
            $table->foreign('UserID')->references('UserID')->on('user')->onDelete('cascade');
            $table->foreign('BukuID')->references('BukuID')->on('buku')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('peminjaman');
    }
};