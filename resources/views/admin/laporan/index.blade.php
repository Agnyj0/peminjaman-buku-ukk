@extends('layouts.admin')

@section('content')

<h2>Laporan Peminjaman</h2>

<form method="GET" action="{{ route('admin.laporan') }}">
    Dari: <input type="date" name="dari" value="{{ request('dari') }}">
    Sampai: <input type="date" name="sampai" value="{{ request('sampai') }}">
    <button type="submit">Filter</button>
</form>

<br>

<a href="{{ route('admin.laporan.pdf', request()->all()) }}">
    <button>Download PDF</button>
</a>

<a href="{{ route('admin.laporan.excel', request()->all()) }}">
    <button>Download Excel</button>
</a>

<br><br>

<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>User</th>
        <th>Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Kembali</th>
        <th>Status</th>
        <th>Denda</th>
        <th>Status Bayar</th>
    </tr>

@forelse($data as $p)
<tr>
    <td>{{ $p->user->name }}</td>
    <td>{{ $p->buku->judul }}</td>
    <td>{{ $p->tanggal_pinjam }}</td>
    <td>{{ $p->tanggal_kembali }}</td>
    <td>{{ $p->status_display }}</td>
    <td>Rp {{ number_format($p->denda_realtime) }}</td>
    <td>{{ $p->status_bayar_fix }}</td>
</tr>
@empty
<tr>
    <td colspan="7" align="center">Tidak ada data</td>
</tr>
@endforelse

</table>

@endsection