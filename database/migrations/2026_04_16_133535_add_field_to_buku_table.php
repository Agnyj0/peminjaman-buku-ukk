<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('buku', function (Blueprint $table) {

            if (!Schema::hasColumn('buku', 'tahun_terbit')) {
                $table->integer('tahun_terbit')->nullable();
            }

            if (!Schema::hasColumn('buku', 'jumlah_halaman')) {
                $table->integer('jumlah_halaman')->nullable();
            }

        });
    }

    public function down()
    {
        Schema::table('buku', function (Blueprint $table) {

            if (Schema::hasColumn('buku', 'tahun_terbit')) {
                $table->dropColumn('tahun_terbit');
            }

            if (Schema::hasColumn('buku', 'jumlah_halaman')) {
                $table->dropColumn('jumlah_halaman');
            }

        });
    }
};