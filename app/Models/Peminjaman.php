<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'denda',
        'status_pembayaran'
    ];

    // RELASI
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ================= ACCESSOR =================

    public function getStatusDisplayAttribute()
    {
        switch ($this->status) {
            case 'dipinjam':
                return 'Sedang Dipinjam';
            case 'dikembalikan':
                return 'Sudah Dikembalikan';
            case 'terlambat':
                return 'Terlambat';
            default:
                return 'Status Tidak Diketahui';
        }
    }

    public function getDendaAttribute()
    {
    if ($this->status == 'dikembalikan') return 0;

    $telat = now()->diffInDays($this->tanggal_kembali, false);

    if ($telat < 0) {
        return abs($telat) * 1000;
    }

    return 0;
    }

    public function getStatusBayarFixAttribute()
    {
        return $this->status_pembayaran;
    }

    // FUNCTION HITUNG DENDA
    public function hitungDenda()
    {
        $telat = Carbon::parse($this->tanggal_kembali)->diffInDays(now(), false);
        return $telat > 0 ? $telat * 1000 : 0;
    }
}