@extends('layouts.admin')

@section('content')

<h1>Data Buku</h1>

<table border="1" cellpadding="10" style="background:white; width:100%;">
    <tr style="background:#e5e7eb;">
        <th>Cover</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    @foreach($buku as $b)
    <tr>
        <td>
            @if($b->cover)
                <img src="{{ asset('storage/'.$b->cover) }}" width="50">
            @else
                -
            @endif
        </td>
        <td>{{ $b->judul }}</td>
        <td>{{ $b->penulis }}</td>
        <td>{{ $b->stok }}</td>
        <td>
            <a href="/buku/{{ $b->id }}/edit">Edit</a>

            <form action="/buku/{{ $b->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection