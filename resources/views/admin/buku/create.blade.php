@extends('layouts.admin')

@section('content')

<div style="max-width:700px; margin:auto; font-family:Arial, sans-serif;">

    <h2 style="margin-bottom:20px;">Tambah Buku</h2>

    <form action="/admin/buku" method="POST" enctype="multipart/form-data"
          style="background:white; padding:20px; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.08);">

        @csrf

        <div style="display:grid; gap:12px;">

            <input type="text" name="judul" placeholder="Judul Buku"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <input type="text" name="penulis" placeholder="Penulis"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <input type="text" name="penerbit" placeholder="Penerbit"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <input type="number" name="tahun_terbit" placeholder="Tahun Terbit"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <input type="number" name="stok" placeholder="Stok"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <input type="number" name="jumlah_halaman" placeholder="Jumlah Halaman"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <textarea name="deskripsi" placeholder="Deskripsi"
                style="padding:10px; border:1px solid #ccc; border-radius:6px; min-height:100px;"></textarea>

            <div>
                <label style="display:block; margin-bottom:5px;">Cover Buku</label>
                <input type="file" name="cover">
            </div>

            <button type="submit"
                style="padding:10px; background:#16a34a; color:white; border:none; border-radius:6px; cursor:pointer;">
                Simpan Buku
            </button>

        </div>

    </form>

</div>

@endsection