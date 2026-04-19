@extends('layouts.admin')

@section('content')

<div style="max-width:800px; margin:auto; font-family:Arial, sans-serif;">

    {{-- HEADER --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

        <h2>Detail Buku</h2>

        <a href="{{ route('admin.buku.index') }}"
           style="padding:8px 14px; background:#e5e7eb; border-radius:6px; text-decoration:none; color:black;">
            ← Kembali
        </a>

    </div>

    {{-- CARD --}}
    <div style="background:white; border-radius:12px; padding:20px; box-shadow:0 6px 18px rgba(0,0,0,0.08);">

        <div style="display:flex; gap:20px; flex-wrap:wrap;">

            {{-- COVER --}}
            <div>
                @if($buku->cover)
                    <img src="{{ asset('storage/'.$buku->cover) }}"
                         style="width:160px; border-radius:10px;">
                @else
                    <div style="width:160px; height:220px; background:#f3f4f6; display:flex; align-items:center; justify-content:center; border-radius:10px; color:#888;">
                        No Cover
                    </div>
                @endif
            </div>

            {{-- INFO --}}
            <div style="flex:1; min-width:250px;">

                <h3 style="margin-top:0;">{{ $buku->judul }}</h3>

                <p><b>Penulis:</b> {{ $buku->penulis }}</p>
                <p><b>Penerbit:</b> {{ $buku->penerbit }}</p>
                <p><b>Tahun:</b> {{ $buku->tahun_terbit }}</p>

                <p>
                    <b>Stok:</b>
                    <span style="color:{{ $buku->stok > 0 ? 'green' : 'red' }}; font-weight:bold;">
                        {{ $buku->stok }}
                    </span>
                </p>

                <p><b>Jumlah Halaman:</b> {{ $buku->jumlah_halaman }}</p>

            </div>

        </div>

        {{-- DESKRIPSI --}}
        <div style="margin-top:20px;">
            <h4>Deskripsi</h4>
            <p style="line-height:1.6; color:#444;">
                {{ $buku->deskripsi }}
            </p>
        </div>

    </div>

</div>

@endsection