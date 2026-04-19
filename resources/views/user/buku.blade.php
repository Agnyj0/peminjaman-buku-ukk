@extends('layouts.user')

@section('content')

<div style="max-width:1100px; margin:20px auto; font-family:Arial, sans-serif;">

    <h2 style="margin-bottom:15px;">Daftar Buku</h2>

    <!-- SEARCH -->
    <form method="GET" style="display:flex; gap:10px; margin-bottom:25px;">
        <input 
            type="text" 
            name="search" 
            placeholder="Cari buku..." 
            style="flex:1; padding:10px 12px; border:1px solid #ddd; border-radius:10px; outline:none;"
        >
        <button 
            class="btn"
            style="padding:10px 16px; border:none; border-radius:10px; background:#2196F3; color:white; cursor:pointer;"
        >
            Cari
        </button>
    </form>

    <!-- GRID -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:20px;">

        @foreach($buku as $b)
        <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 6px 18px rgba(0,0,0,0.08); transition:0.2s;">

            <!-- COVER -->
            <div style="height:220px; overflow:hidden; background:#f5f5f5;">
                <img 
                    src="{{ asset('storage/' . $b->cover) }}" 
                    style="width:100%; height:100%; object-fit:cover;"
                >
            </div>

            <!-- CONTENT -->
            <div style="padding:15px;">

                <h4 style="margin:0 0 5px 0;">{{ $b->judul }}</h4>

                <p style="font-size:13px; color:#777; margin-bottom:10px;">
                    {{ $b->penulis }}
                </p>

                <!-- STATUS -->
                <p style="margin-bottom:12px;">
                    @if($b->stok > 0)
                        <span style="padding:4px 10px; background:#e8f5e9; color:#2e7d32; border-radius:20px; font-size:12px;">
                            Tersedia
                        </span>
                    @else
                        <span style="padding:4px 10px; background:#ffebee; color:#c62828; border-radius:20px; font-size:12px;">
                            Habis
                        </span>
                    @endif
                </p>

                <!-- BUTTON -->
                <a href="{{ route('buku.show.user', $b->id) }}">
                    <button 
                        style="width:100%; padding:10px; border:none; border-radius:10px; background:#4CAF50; color:white; cursor:pointer;"
                    >
                        Detail
                    </button>
                </a>

            </div>

        </div>
        @endforeach

    </div>

</div>

@endsection