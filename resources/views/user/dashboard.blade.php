@extends('layouts.user')

@section('content')

<h1>Dashboard User</h1>

<p>Halo, {{ $user->name }}</p>

<br>

<div style="display:flex; gap:20px;">

    <div style="background:#4CAF50; color:white; padding:20px; border-radius:10px; width:150px;">
        <h4>Sedang Dipinjam</h4>
        <h2>{{ $dipinjam }}</h2>
    </div>

    <div style="background:#2196F3; color:white; padding:20px; border-radius:10px; width:150px;">
        <h4>Selesai</h4>
        <h2>{{ $selesai }}</h2>
    </div>

</div>

<br><br>

<h3>Riwayat Peminjaman</h3>

<table border="1" cellpadding="10" style="width:100%; background:white;">
    <tr>
        <th>Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Kembali</th>
        <th>Status</th>
    </tr>

@forelse($peminjaman as $p)
<tr>
    <td>{{ $p->buku->judul ?? '-' }}</td>
    <td>{{ $p->tanggal_pinjam }}</td>
    <td>{{ $p->tanggal_kembali }}</td>
    <td>{{ $p->status }}</td>
</tr>
@empty
<tr>
    <td colspan="4" style="text-align:center;">
        Belum ada peminjaman
    </td>
</tr>
@endforelse

</table>

@endsection