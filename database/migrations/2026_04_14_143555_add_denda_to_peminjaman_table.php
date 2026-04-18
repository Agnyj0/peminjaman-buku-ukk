<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
{
    Schema::table('peminjaman', function (Blueprint $table) {
        $table->integer('denda')->default(0);
        $table->string('status_pembayaran')->default('belum_bayar');
    });
}

public function down(): void
{
    Schema::table('peminjaman', function (Blueprint $table) {
        $table->dropColumn(['denda', 'status_pembayaran']);
    });
}

};