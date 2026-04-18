@extends('layouts.user')

@section('content')

<h2 style="margin-bottom:20px;">Riwayat Peminjaman</h2>

<div class="card">

<table width="100%" cellpadding="10">
<tr style="background:#f1f5f9;">
    <th>Buku</th>
    <th>Tanggal</th>
    <th>Kembali</th>
    <th>Status</th>
    <th>Denda</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $d->buku->judul }}</td>
    <td>{{ $d->tanggal_pinjam }}</td>
    <td>{{ $d->tanggal_kembali }}</td>
    <td>{{ $d->status }}</td>
    <td>Rp {{ number_format($d->denda) }}</td>
</tr>
@endforeach

</table>

</div>

@endsection