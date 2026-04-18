@extends('layouts.admin')

@section('content')
<h2>Data Peminjaman</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>User</th>
        <th>Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Status</th>
        <th>Denda</th>
        <th>Aksi</th>
    </tr>

    @foreach($peminjaman as $p)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $p->user->name }}</td>
        <td>{{ $p->buku->judul }}</td>
        <td>{{ $p->tanggal_pinjam }}</td>
        <td>{{ $p->tanggal_kembali }}</td>
        <td>{{ $p->status }}</td>
        <td>Rp {{ number_format($p->denda) }}</td>
        <td>

            @if($p->status == 'dipinjam')
                <form action="{{ route('admin.peminjaman.update', $p->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit">Kembalikan</button>
                </form>
            @else
                <span>Sudah dikembalikan</span>
            @endif

        </td>
    </tr>
    @endforeach

</table>
@endsection