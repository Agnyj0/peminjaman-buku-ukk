@extends('layouts.user')

@section('content')

<h2 style="margin-bottom:20px;">📚 Detail Buku</h2>

{{-- NOTIF --}}
@if(session('success'))
    <div style="background:#d4edda; color:#155724; padding:10px; border-radius:8px; margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#f8d7da; color:#721c24; padding:10px; border-radius:8px; margin-bottom:10px;">
        {{ session('error') }}
    </div>
@endif

<div style="
    background:white;
    padding:25px;
    width:600px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
">

    {{-- COVER --}}
    <div style="text-align:center; margin-bottom:15px;">
        <img src="{{ asset('storage/' . $buku->cover) }}" 
             style="width:150px; border-radius:8px;">
    </div>

    <hr>

    {{-- DATA --}}
    <p><b>Judul:</b> {{ $buku->judul }}</p>
    <p><b>Penulis:</b> {{ $buku->penulis }}</p>
    <p><b>Penerbit:</b> {{ $buku->penerbit ?? '-' }}</p>
    <p><b>Tahun Terbit:</b> {{ $buku->tahun_terbit ?? '-' }}</p>
    <p><b>Jumlah Halaman:</b> {{ $buku->jumlah_halaman ?? '-' }}</p>

    {{-- STOK --}}
    <p>
        <b>Stok:</b> 
        @if($buku->stok > 0)
            <span style="color:green;">{{ $buku->stok }}</span>
        @else
            <span style="color:red;">Habis</span>
        @endif
    </p>

    <hr>

    {{-- DESKRIPSI --}}
    <p><b>Deskripsi:</b></p>
    <p style="text-align:justify; color:#555;">
        {{ $buku->deskripsi ?? 'Tidak ada deskripsi' }}
    </p>

    <hr>

    {{-- INFO PINJAM --}}
    <div style="background:#eef5ff; padding:12px; border-radius:8px; margin-bottom:15px;">
        📅 <b>Tanggal Pinjam:</b> {{ now()->format('d M Y') }} <br>
        ⏳ <b>Batas Kembali:</b> {{ now()->addDays(7)->format('d M Y') }} <br>
        📌 <b>Durasi:</b> 7 hari
    </div>

    {{-- 🔥 CEK SUDAH PINJAM --}}
    @php
        $sudahPinjam = \App\Models\Peminjaman::where('user_id', auth()->id())
            ->where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->exists();
    @endphp

    {{-- BUTTON --}}
    @if($buku->stok > 0 && !$sudahPinjam)

        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            <input type="hidden" name="buku_id" value="{{ $buku->id }}">
            <button type="submit" style="
                background:#007bff;
                color:white;
                padding:10px 15px;
                border:none;
                border-radius:6px;
                cursor:pointer;
            ">
                📚 Pinjam Buku
            </button>
        </form>

    @elseif($sudahPinjam)

        <button disabled style="
            background:gray;
            color:white;
            padding:10px;
            border:none;
            border-radius:6px;
        ">
            ✔ Sudah Dipinjam
        </button>

    @else

        <div style="color:red; font-weight:bold;">
            ❌ Buku tidak tersedia
        </div>

    @endif

    <br>

    {{-- BACK --}}
    <a href="{{ route('buku.user') }}">← Kembali</a>

</div>

@endsection