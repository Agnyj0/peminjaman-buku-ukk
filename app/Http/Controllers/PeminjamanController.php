<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // USER LIST
    public function index()
    {
        $data = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('peminjaman.index', compact('data'));
    }

    // STORE PINJAM
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok habis');
        }

        $cek = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $request->buku_id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($cek) {
            return back()->with('error', 'Buku masih dipinjam');
        }

        $now = Carbon::now();

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $now,
            'tanggal_kembali' => $now->copy()->addDays(7), // batas
            'status' => 'dipinjam',
            'denda' => 0,
            'status_pembayaran' => 'belum_bayar'
        ]);

        $buku->decrement('stok');

        return back()->with('success', 'Berhasil pinjam');
    }

    // RIWAYAT USER
    public function riwayat()
    {
        $data = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('peminjaman.riwayat', compact('data'));
    }

    // KEMBALIKAN (FIXED TOTAL)
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Sudah dikembalikan');
        }

        $now = Carbon::now();
        $deadline = Carbon::parse($peminjaman->tanggal_kembali);

        // denda
        $denda = 0;
        if ($now->gt($deadline)) {
            $denda = $deadline->diffInDays($now) * 1000;
        }

        // update REAL return time
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => $now,
            'denda' => $denda,
            'status_pembayaran' => $denda > 0 ? 'belum_bayar' : 'lunas',
        ]);

        $peminjaman->buku->increment('stok');

        return back()->with('success', 'Buku dikembalikan');
    }

    public function indexAdmin()
    {
        $peminjaman = Peminjaman::with(['user','buku'])
            ->latest()
            ->get();

        return view('admin.peminjaman', compact('peminjaman'));
    }
}