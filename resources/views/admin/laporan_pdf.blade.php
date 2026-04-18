<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body {
            font-family: sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 6px;
            font-size: 12px;
        }
        th {
            background: #eee;
        }
    </style>
</head>
<body>

    <h2>Laporan Peminjaman</h2>

    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Kembali</th>
                <th>Status</th>
                <th>Denda</th>
                <th>Status Bayar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $p)
            <tr>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->buku->judul }}</td>
                <td>{{ $p->tanggal_pinjam }}</td>
                <td>{{ $p->tanggal_kembali }}</td>
                <td>{{ $p->status }}</td>
                <td>Rp {{ $p->denda }}</td>
                <td>{{ $p->status_pembayaran }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>