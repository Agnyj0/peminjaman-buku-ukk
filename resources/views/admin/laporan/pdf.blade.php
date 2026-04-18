<h2 style="text-align:center;">Laporan Peminjaman</h2>

<table border="1" cellpadding="5" width="100%">
    <tr>
        <th>No</th>
        <th>User</th>
        <th>Buku</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
        <th>Status</th>
        <th>Denda</th>
    </tr>

@foreach($data as $i => $d)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $d->user->name }}</td>
    <td>{{ $d->buku->judul }}</td>
    <td>{{ $d->tanggal_pinjam }}</td>
    <td>{{ $d->tanggal_kembali }}</td>
    <td>{{ $d->status }}</td>
    <td>{{ $d->denda_realtime ?? 0 }}</td>
</tr>
@endforeach

</table>