@extends('layouts.admin')

@section('content')

<h1>Data Buku</h1>

@if(session('success'))
    <p style="color:green;">
        {{ session('success') }}
    </p>
@endif

{{-- SEARCH ENGINE --}}
<form method="GET" action="{{ route('admin.buku.index') }}" style="margin-bottom:15px; margin-top:10px;">

    <input 
        type="text"
        name="search"
        placeholder="Cari judul / penulis / penerbit..."
        value="{{ request('search') }}"
        style="padding:8px; width:300px;"
    >

    <button type="submit" style="padding:8px 12px; background:#2563eb; color:white; border:none; border-radius:5px;">
        🔍 Cari
    </button>

    @if(request('search'))
        <a href="{{ route('admin.buku.index') }}" style="margin-left:10px;">
            Reset
        </a>
    @endif

</form>

{{-- BUTTON TAMBAH --}}
<a href="{{ route('admin.buku.create') }}">
    <button style="background:green; color:white; padding:8px 12px; border:none; border-radius:5px;">
        + Tambah Buku
    </button>
</a>

<br><br>

{{-- TABLE --}}
<table border="1" cellpadding="10" style="width:100%; background:white; border-collapse:collapse;">
    <tr style="background:#e5e7eb;">
        <th>No</th>
        <th>Cover</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Tahun</th>
        <th>Halaman</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

@forelse($buku as $index => $b)
<tr>
    <td>{{ $buku->firstItem() + $index }}</td>

    <td>
        @if($b->cover)
            <img src="{{ asset('storage/' . $b->cover) }}" width="60">
        @else
            -
        @endif
    </td>

    <td>{{ $b->judul }}</td>
    <td>{{ $b->penulis }}</td>
    <td>{{ $b->penerbit }}</td>
    <td>{{ $b->tahun_terbit }}</td>
    <td>{{ $b->jumlah_halaman }}</td>
    <td>
        @if($b->stok > 0)
            <span style="color:green; font-weight:bold;">
                {{ $b->stok }}
            </span>
        @else
            <span style="color:red; font-weight:bold;">
                Habis
            </span>
        @endif
    </td>

    <td>
        <a href="{{ route('admin.buku.show', $b->id) }}">
            <button>Lihat</button>
        </a>

        <a href="{{ route('admin.buku.edit', $b->id) }}">
            <button>Edit</button>
        </a>

        <form action="{{ route('admin.buku.destroy', $b->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Hapus buku ini?')" style="background:red; color:white;">
                Hapus
            </button>
        </form>
    </td>
</tr>

@empty
<tr>
    <td colspan="9" style="text-align:center;">
        Tidak ada data buku
    </td>
</tr>
@endforelse

</table>

<br>

{{-- PAGINATION (IMPORTANT + SEARCH SAFE) --}}
{{ $buku->withQueryString()->links() }}

@endsection