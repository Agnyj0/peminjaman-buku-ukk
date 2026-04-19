@extends('layouts.user')

@section('content')

<div style="max-width:900px; margin:20px auto; font-family:Arial, sans-serif;">

    <h2 style="margin-bottom:20px;">Detail Buku</h2>

    {{-- CARD --}}
    <div style="background:white; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.08); overflow:hidden;">

        {{-- COVER --}}
        <div style="padding:25px; text-align:center; background:#f9f9f9;">
            <img src="{{ asset('storage/' . $buku->cover) }}"
                 style="width:160px; height:220px; object-fit:cover; border-radius:12px;">
        </div>

        {{-- CONTENT --}}
        <div style="padding:25px;">

            <h3>{{ $buku->judul }}</h3>
            <p style="color:#777;">{{ $buku->penulis }}</p>

            <hr>

            <p><b>Penerbit:</b> {{ $buku->penerbit ?? '-' }}</p>
            <p><b>Tahun:</b> {{ $buku->tahun_terbit ?? '-' }}</p>
            <p><b>Halaman:</b> {{ $buku->jumlah_halaman ?? '-' }}</p>

            <p><b>Stok:</b>
                @if($buku->stok > 0)
                    <span style="color:green;">{{ $buku->stok }}</span>
                @else
                    <span style="color:red;">Habis</span>
                @endif
            </p>

            <hr>

            <p><b>Deskripsi:</b></p>
            <p style="color:#555;">{{ $buku->deskripsi ?? 'Tidak ada deskripsi' }}</p>

            <hr>

            {{-- FIX PINJAM INFO (NO NOW()) --}}
            @php
                $peminjamanAktif = \App\Models\Peminjaman::where('user_id', auth()->id())
                    ->where('buku_id', $buku->id)
                    ->where('status', 'dipinjam')
                    ->first();
            @endphp

            <div style="background:#eef5ff; padding:15px; border-radius:12px; margin-bottom:20px;">

                @if($peminjamanAktif)

                    <b>Tanggal Pinjam:</b> {{ $peminjamanAktif->tanggal_pinjam }} <br>
                    <b>Batas Kembali:</b> {{ $peminjamanAktif->tanggal_kembali }} <br>
                    <b>Durasi:</b> 7 hari

                @else

                    <b>Tanggal Pinjam:</b> akan otomatis saat dipinjam <br>
                    <b>Batas Kembali:</b> +7 hari dari tanggal pinjam <br>
                    <b>Durasi:</b> 7 hari

                @endif

            </div>

            {{-- BUTTON --}}
            @php
                $sudahPinjam = \App\Models\Peminjaman::where('user_id', auth()->id())
                    ->where('buku_id', $buku->id)
                    ->where('status', 'dipinjam')
                    ->exists();
            @endphp

            @if($buku->stok > 0 && !$sudahPinjam)

                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">

                    <button style="width:100%; background:#4CAF50; color:white; padding:12px; border:none; border-radius:10px;">
                        Pinjam Buku
                    </button>
                </form>

            @elseif($sudahPinjam)

                <button disabled style="width:100%; background:gray; color:white; padding:12px; border:none; border-radius:10px;">
                    Sudah Dipinjam
                </button>

            @else

                <div style="color:red; text-align:center;">Buku tidak tersedia</div>

            @endif

        </div>
    </div>

</div>

@endsection