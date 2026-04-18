@extends('layouts.user')

@section('content')

<h2 style="margin-bottom:20px;">📚 Daftar Buku</h2>

<form method="GET" style="margin-bottom:20px;">
    <input type="text" name="search" placeholder="Cari buku..." style="padding:8px;">
    <button class="btn">Cari</button>
</form>

<div class="grid">

@foreach($buku as $b)
<div class="book-card">

    <img src="{{ asset('storage/' . $b->cover) }}">

    <h4>{{ $b->judul }}</h4>
    <p style="font-size:13px; color:gray;">{{ $b->penulis }}</p>

    <p>
        @if($b->stok > 0)
            <span style="color:green;">Tersedia</span>
        @else
            <span style="color:red;">Habis</span>
        @endif
    </p>

    <a href="{{ route('buku.show.user', $b->id) }}">
        <button class="btn">Detail</button>
    </a>

</div>
@endforeach

</div>

@endsection