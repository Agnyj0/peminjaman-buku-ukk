<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\PeminjamanExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PeminjamanController extends Controller
{
    // ================= USER =================
    public function index()
    {
        $data = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('peminjaman.index', compact('data'));
    }

    // ================= STORE (PINJAM) =================
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        // ❌ STOK HABIS
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis');
        }

        // ❌ CEK DOUBLE PINJAM
        $sudahDipinjam = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $request->buku_id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahDipinjam) {
            return back()->with('error', 'Kamu masih meminjam buku ini');
        }

        // ✅ SIMPAN
        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'dipinjam',
            'denda' => 0,
            'status_pembayaran' => 'belum_bayar'
        ]);

        // ✅ KURANGI STOK
        $buku->decrement('stok');

        return redirect()->route('buku.user')
            ->with('success', 'Buku berhasil dipinjam');
    }

    // ================= RIWAYAT =================
    public function riwayat()
    {
        $data = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('peminjaman.index', compact('data'));
    }

    // ================= KEMBALIKAN =================
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan');
        }

        $today = Carbon::now();
        $deadline = Carbon::parse($peminjaman->tanggal_kembali);

        $denda = 0;

        // ✅ HITUNG DENDA (REAL-TIME)
        if ($today->gt($deadline)) {
            $telat = $deadline->diffInDays($today);
            $denda = $telat * 1000;
        }

        // ✅ UPDATE DATA
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => $today,
            'denda' => $denda,
            'status_pembayaran' => $denda > 0 ? 'belum_bayar' : 'lunas'
        ]);

        // ✅ TAMBAH STOK
        $peminjaman->buku->increment('stok');

        return back()->with('success', 'Buku berhasil dikembalikan');
    }

    // ================= ADMIN =================
    public function indexAdmin()
    {
        $peminjaman = Peminjaman::with(['user','buku'])
            ->latest()
            ->get();

        return view('admin.peminjaman', compact('peminjaman'));
    }

    public function update(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Sudah dikembalikan');
        }

        // 🔥 GUNAKAN FUNCTION MODEL (BIAR RAPI)
        $denda = $peminjaman->hitungDenda();

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => now(),
            'denda' => $denda,
            'status_pembayaran' => $denda > 0 ? 'belum_bayar' : 'lunas'
        ]);

        $peminjaman->buku->increment('stok');

        return back()->with('success', 'Buku berhasil dikembalikan');
    }

    // ================= BAYAR =================
    public function bayar(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        $peminjaman->update([
            'status_pembayaran' => 'lunas'
        ]);

        return back()->with('success', 'Pembayaran berhasil');
    }

    // ================= NOTIFIKASI =================
    public function notif()
    {
        $notif = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', '<=', now()->addDays(2))
            ->get();

        return view('user.notif', compact('notif'));
    }

    // ================= LAPORAN =================
    public function laporan(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);

        if ($request->dari && $request->sampai) {
            $query->whereBetween('tanggal_pinjam', [
                $request->dari,
                $request->sampai
            ]);
        }

        $data = $query->latest()->get();

        return view('admin.laporan.index', compact('data'));
    }

    // ================= PDF =================
    public function exportPdf(Request $request)
    {
        $query = Peminjaman::with(['user','buku']);

        if ($request->dari && $request->sampai) {
            $query->whereBetween('tanggal_pinjam', [
                $request->dari,
                $request->sampai
            ]);
        }

        $data = $query->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('data'));

        return $pdf->download('laporan_peminjaman.pdf');
    }

    // ================= EXCEL =================
    public function exportExcel(Request $request)
    {
        return Excel::download(
            new PeminjamanExport($request->dari, $request->sampai),
            'laporan_peminjaman.xlsx'
        );
    }
}