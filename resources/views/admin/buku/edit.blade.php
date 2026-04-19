@extends('layouts.admin')

@section('content')

<div style="max-width:700px; margin:auto; font-family:Arial, sans-serif;">

    <h2 style="margin-bottom:20px;">Edit Buku</h2>

    <form action="/admin/buku/{{ $buku->id }}" method="POST" enctype="multipart/form-data"
          style="background:white; padding:20px; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.08);">

        @csrf
        @method('PUT')

        <div style="display:grid; gap:12px;">

            <input type="text" name="judul" value="{{ $buku->judul }}"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <input type="text" name="penulis" value="{{ $buku->penulis }}"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <input type="text" name="penerbit" value="{{ $buku->penerbit }}"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <input type="number" name="tahun_terbit" value="{{ $buku->tahun_terbit }}"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <input type="number" name="stok" value="{{ $buku->stok }}"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <input type="number" name="jumlah_halaman" value="{{ $buku->jumlah_halaman }}"
                style="padding:10px; border:1px solid #ccc; border-radius:6px;">

            <textarea name="deskripsi"
                style="padding:10px; border:1px solid #ccc; border-radius:6px; min-height:100px;">{{ $buku->deskripsi }}</textarea>

            <div>
                <label style="display:block; margin-bottom:5px;">Cover Buku (opsional)</label>
                <input type="file" name="cover">
            </div>

            {{-- PREVIEW COVER --}}
            @if($buku->cover)
                <div style="margin-top:10px;">
                    <small style="color:#555;">Cover saat ini:</small><br>
                    <img src="{{ asset('storage/'.$buku->cover) }}"
                         style="width:120px; margin-top:5px; border-radius:6px;">
                </div>
            @endif

            <button type="submit"
                style="padding:10px; background:#2563eb; color:white; border:none; border-radius:6px; cursor:pointer;">
                Update Buku
            </button>

        </div>

    </form>

</div>

@endsection