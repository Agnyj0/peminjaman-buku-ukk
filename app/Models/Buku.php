<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
    'cover',
    'judul',
    'penulis',
    'penerbit',
    'tahun_terbit',
    'stok',
    'deskripsi',
    'jumlah_halaman' 
    ];

    // RELASI KE PEMINJAMAN
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}