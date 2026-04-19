@extends('layouts.admin')

@section('content')

<div class="card">

    <h2 style="margin-bottom:15px;">Data Buku</h2>

    {{-- SUCCESS --}}
    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:10px 12px; border-radius:8px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH --}}
    <form method="GET" action="{{ route('admin.buku.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:15px;">

        <input 
            type="text"
            name="search"
            placeholder="Cari judul / penulis / penerbit..."
            value="{{ request('search') }}"
            style="padding:10px; width:280px; border:1px solid #ddd; border-radius:8px;"
        >

        <button type="submit" style="
            padding:10px 14px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
        ">
            🔍 Cari
        </button>

        @if(request('search'))
            <a href="{{ route('admin.buku.index') }}" style="
                padding:10px 14px;
                background:#e5e7eb;
                color:#111;
                border-radius:8px;
                text-decoration:none;
            ">
                Reset
            </a>
        @endif

    </form>

    {{-- TAMBAH --}}
    <a href="{{ route('admin.buku.create') }}">
        <button style="
            background:#16a34a;
            color:white;
            padding:10px 14px;
            border:none;
            border-radius:8px;
            cursor:pointer;
            margin-bottom:15px;
        ">
            + Tambah Buku
        </button>
    </a>

    {{-- TABLE WRAPPER --}}
    <div style="overflow-x:auto; background:white; border-radius:12px;">

        <table style="width:100%; border-collapse:collapse; min-width:900px;">

            <thead>
                <tr style="background:#f3f4f6;">
                    <th style="padding:12px;">No</th>
                    <th style="padding:12px;">Cover</th>
                    <th style="padding:12px;">Judul</th>
                    <th style="padding:12px;">Penulis</th>
                    <th style="padding:12px;">Penerbit</th>
                    <th style="padding:12px;">Tahun</th>
                    <th style="padding:12px;">Halaman</th>
                    <th style="padding:12px;">Stok</th>
                    <th style="padding:12px;">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($buku as $index => $b)
                <tr style="border-bottom:1px solid #eee;">

                    <td style="padding:12px;">
                        {{ $buku->firstItem() + $index }}
                    </td>

                    <td style="padding:12px;">
                        @if($b->cover)
                            <img src="{{ asset('storage/' . $b->cover) }}" width="50" style="border-radius:6px;">
                        @else
                            -
                        @endif
                    </td>

                    <td style="padding:12px;">{{ $b->judul }}</td>
                    <td style="padding:12px;">{{ $b->penulis }}</td>
                    <td style="padding:12px;">{{ $b->penerbit }}</td>
                    <td style="padding:12px;">{{ $b->tahun_terbit }}</td>
                    <td style="padding:12px;">{{ $b->jumlah_halaman }}</td>

                    <td style="padding:12px;">
                        @if($b->stok > 0)
                            <span style="color:#16a34a; font-weight:bold;">
                                {{ $b->stok }}
                            </span>
                        @else
                            <span style="color:#dc2626; font-weight:bold;">
                                Habis
                            </span>
                        @endif
                    </td>

                    <td style="padding:12px; display:flex; gap:6px;">

                        <a href="{{ route('admin.buku.show', $b->id) }}">
                            <button style="padding:6px 10px; border:none; border-radius:6px; background:#3b82f6; color:white;">
                                Lihat
                            </button>
                        </a>

                        <a href="{{ route('admin.buku.edit', $b->id) }}">
                            <button style="padding:6px 10px; border:none; border-radius:6px; background:#f59e0b; color:white;">
                                Edit
                            </button>
                        </a>

                        <form action="{{ route('admin.buku.destroy', $b->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Hapus buku ini?')" style="
                                padding:6px 10px;
                                border:none;
                                border-radius:6px;
                                background:#ef4444;
                                color:white;
                                cursor:pointer;
                            ">
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center; padding:20px; color:#777;">
                        Tidak ada data buku
                    </td>
                </tr>
            @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top:15px;">
        {{ $buku->withQueryString()->links() }}
    </div>

</div>

@endsection