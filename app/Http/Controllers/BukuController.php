<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // =========================
    // LIST DATA (ADMIN)
    // =========================
    public function index()
    {
        $search = request('search');

        $buku = Buku::latest()
            ->when($search, function ($q) use ($search) {
                $q->where('judul', 'like', "%$search%")
                  ->orWhere('penulis', 'like', "%$search%")
                  ->orWhere('penerbit', 'like', "%$search%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('admin.buku.index', compact('buku', 'search'));
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function create()
    {
        return view('admin.buku.create');
    }

    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'cover' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
            'jumlah_halaman' => 'required|numeric',
            'deskripsi' => 'nullable'
        ]);

        // upload cover
        $cover = $request->file('cover')->store('cover_buku', 'public');

        Buku::create([
            'cover' => $cover,
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
            'jumlah_halaman' => $request->jumlah_halaman,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    // =========================
    // DETAIL (ADMIN)
    // =========================
    public function show(Buku $buku)
    {
        return view('admin.buku.show', compact('buku'));
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit(Buku $buku)
    {
        return view('admin.buku.edit', compact('buku'));
    }

    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
            'jumlah_halaman' => 'required|numeric',
            'deskripsi' => 'nullable',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // upload cover baru jika ada
        if ($request->hasFile('cover')) {

            // hapus cover lama
            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }

            $buku->cover = $request->file('cover')->store('cover_buku', 'public');
        }

        $buku->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
            'jumlah_halaman' => $request->jumlah_halaman,
            'deskripsi' => $request->deskripsi,
            'cover' => $buku->cover
        ]);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil diupdate');
    }

    // =========================
    // HAPUS DATA
    // =========================
    public function destroy(Buku $buku)
    {
        if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus');
    }

    // =========================
    // DETAIL UNTUK USER
    // =========================
    public function showUser($id)
    {
        $buku = Buku::findOrFail($id);

        return view('user.detail_buku', compact('buku'));
    }
}