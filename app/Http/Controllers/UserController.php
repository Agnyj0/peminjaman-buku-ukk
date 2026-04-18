<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\Buku;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // semua peminjaman user login
        $peminjaman = Peminjaman::with('buku')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // yang masih dipinjam
        $dipinjam = $peminjaman->where('status', 'dipinjam')->count();

        // yang sudah selesai
        $selesai = $peminjaman->where('status', 'dikembalikan')->count();

        return view('user.dashboard', [
            'user' => $user,
            'peminjaman' => $peminjaman,
            'dipinjam' => $dipinjam,
            'selesai' => $selesai,
        ]);
    }
}