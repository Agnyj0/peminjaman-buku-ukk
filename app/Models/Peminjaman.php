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
        'tanggal_dikembalikan',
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
        return match ($this->status) {
            'dipinjam' => 'Sedang Dipinjam',
            'dikembalikan' => 'Sudah Dikembalikan',
            'terlambat' => 'Terlambat',
            default => 'Status Tidak Diketahui',
        };
    }

    // ================= Denda REAL-TIME (AMAN) =================
    public function getDendaRealtimeAttribute()
    {
        if ($this->status === 'dikembalikan') {
            return $this->denda; // pakai data asli DB
        }

        $now = Carbon::now();
        $deadline = Carbon::parse($this->tanggal_kembali);

        if ($now->gt($deadline)) {
            return $deadline->diffInDays($now) * 1000;
        }

        return 0;
    }

    // ================= FUNCTION =================
    public function hitungDenda()
    {
        $now = Carbon::now();
        $deadline = Carbon::parse($this->tanggal_kembali);

        return $now->gt($deadline)
            ? $deadline->diffInDays($now) * 1000
            : 0;
    }
}