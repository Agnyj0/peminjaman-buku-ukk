@extends('layouts.admin')

@section('content')

<h1>Tambah Buku</h1>

<form action="/admin/buku" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="judul" placeholder="Judul"><br><br>
    <input type="text" name="penulis" placeholder="Penulis"><br><br>
    <input type="text" name="penerbit" placeholder="Penerbit"><br><br>
    <input type="number" name="tahun_terbit" placeholder="Tahun Terbit"><br><br>
    <input type="number" name="stok" placeholder="Stok"><br><br>
    <input type="number" name="jumlah_halaman" placeholder="Jumlah Halaman"><br><br>

    <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br><br>

    <input type="file" name="cover"><br><br>

    <button type="submit">Simpan</button>
</form>

@endsection