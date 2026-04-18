@extends('layouts.admin')

@section('content')

<h1>Edit Buku</h1>

<form action="/admin/buku/{{ $buku->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="judul" value="{{ $buku->judul }}"><br><br>
    <input type="text" name="penulis" value="{{ $buku->penulis }}"><br><br>
    <input type="text" name="penerbit" value="{{ $buku->penerbit }}"><br><br>
    <input type="number" name="tahun_terbit" value="{{ $buku->tahun_terbit }}"><br><br>
    <input type="number" name="stok" value="{{ $buku->stok }}"><br><br>
    <input type="number" name="jumlah_halaman" value="{{ $buku->jumlah_halaman }}">

    <textarea name="deskripsi">{{ $buku->deskripsi }}</textarea><br><br>

    <input type="file" name="cover"><br><br>

    <button type="submit">Update</button>
</form>

@endsection