@extends('layouts.admin')

@section('content')

<h1>Detail Buku</h1>

<a href="{{ route('admin.buku.index') }}">
    <button>Kembali</button>
</a>

<br><br>

@if($buku->cover)
    <img src="{{ asset('storage/' . $buku->cover) }}" width="150">
@endif

<p><b>Judul:</b> {{ $buku->judul }}</p>
<p><b>Penulis:</b> {{ $buku->penulis }}</p>
<p><b>Penerbit:</b> {{ $buku->penerbit }}</p>
<p><b>Tahun:</b> {{ $buku->tahun_terbit }}</p>
<p><b>Stok:</b> {{ $buku->stok }}</p>
<p><b>Jumlah Halaman:</b><br>{{ $buku->jumlah_halaman }}</p>
<p><b>Deskripsi:</b><br>{{ $buku->deskripsi }}</p>

@endsection