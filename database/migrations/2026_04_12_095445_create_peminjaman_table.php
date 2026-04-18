<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {
    Schema::create('peminjaman', function (Blueprint $table) {
        $table->id();

        // RELASI
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('buku_id')->constrained()->onDelete('cascade');

        // DATA PINJAM
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');

        // STATUS
        $table->enum('status', ['dipinjam', 'dikembalikan'])->default('dipinjam');

        // DENDA (WAJIB ADA)
        $table->integer('denda')->default(0);

        // PEMBAYARAN
        $table->string('metode_pembayaran')->nullable();
        $table->string('bukti_pembayaran')->nullable();
        $table->enum('status_pembayaran', ['belum_bayar','menunggu_verifikasi','lunas'])->default('belum_bayar');

        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};