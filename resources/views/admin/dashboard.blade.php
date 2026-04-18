@extends('layouts.admin')

@section('content')

{{-- HEADER --}}
<div style="display:flex; justify-content:space-between; align-items:center;">

    <div>
        <h1>Admin Dashboard</h1>

        <div style="margin-top:5px;">
            <strong>Login sebagai:</strong> {{ $admin->name }} <br>
            <small>{{ $admin->email }}</small>
        </div>
    </div>

    {{-- SEARCH GLOBAL --}}
    <form method="GET" style="display:flex; gap:8px; align-items:center;">

        <input 
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari user / buku / peminjaman..."
            style="padding:8px;border:1px solid #ccc;border-radius:6px;width:260px;"
        >

        <button type="submit"
            style="background:#2563eb;color:white;padding:8px 14px;border:none;border-radius:6px;">
            Search
        </button>

        @if(request('search'))
            <a href="{{ route('admin.dashboard') }}"
               style="color:red;margin-left:5px;">
                Reset
            </a>
        @endif

    </form>

    {{-- LOGOUT --}}
    <form method="POST" action="{{ route('logout') }}" id="logout-form">
        @csrf

        <button type="button"
            onclick="confirmLogout()"
            style="background:red;color:white;padding:8px 14px;border:none;border-radius:6px;">
            Logout
        </button>
    </form>

</div>

<script>
function confirmLogout() {
    if (confirm("Yakin mau logout dari akun ini?")) {
        document.getElementById('logout-form').submit();
    }
}
</script>

{{-- STATISTIK --}}
<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:15px; margin-top:20px;">

    <div style="background:white; padding:15px; border-radius:10px;">
        <h3>Total Buku</h3>
        <p style="font-size:20px;">{{ $totalBuku }}</p>
    </div>

    <div style="background:white; padding:15px; border-radius:10px;">
        <h3>Total User</h3>
        <p style="font-size:20px;">{{ $totalUser }}</p>
    </div>

    <div style="background:white; padding:15px; border-radius:10px;">
        <h3>Total Peminjaman</h3>
        <p style="font-size:20px;">{{ $totalPeminjaman }}</p>
    </div>

    <div style="background:#dbeafe; padding:15px; border-radius:10px;">
        <h3>Aktif</h3>
        <p style="font-size:20px;">{{ $peminjamanAktif }}</p>
    </div>

    <div style="background:#fee2e2; padding:15px; border-radius:10px;">
        <h3>Terlambat</h3>
        <p style="font-size:20px; color:red;">{{ $terlambat }}</p>
    </div>

    <div style="background:#ecfdf5; padding:15px; border-radius:10px;">
        <h3>Total Denda</h3>
        <p style="font-size:20px;">Rp {{ number_format($totalDenda) }}</p>
    </div>

    <div style="background:#fee2e2; padding:15px; border-radius:10px;">
        <h3>Belum Dibayar</h3>
        <p style="font-size:20px;">Rp {{ number_format($totalBelumBayar) }}</p>
    </div>

    <div style="background:#dcfce7; padding:15px; border-radius:10px;">
        <h3>Sudah Dibayar</h3>
        <p style="font-size:20px;">Rp {{ number_format($totalLunas) }}</p>
    </div>

</div>

{{-- TERLAMBAT --}}
<h2 style="margin-top:30px;">Peminjaman Terlambat</h2>

<table border="1" cellpadding="10" style="background:white; width:100%;">
    <tr style="background:#fee2e2;">
        <th>User</th>
        <th>Buku</th>
        <th>Telat (hari)</th>
        <th>Denda</th>
    </tr>

    @forelse($listTerlambat as $p)
    @php
        $telat = \Carbon\Carbon::parse($p->tanggal_kembali)->diffInDays(now());
        $denda = $telat * 1000;
    @endphp
    <tr>
        <td>{{ $p->user->name ?? '-' }}</td>
        <td>{{ $p->buku->judul ?? '-' }}</td>
        <td style="color:red;font-weight:bold;">{{ $telat }} hari</td>
        <td>Rp {{ number_format($denda) }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="4" style="text-align:center;">Tidak ada yang telat</td>
    </tr>
    @endforelse
</table>

{{-- JATUH TEMPO --}}
<h2 style="margin-top:30px;">Jatuh Tempo Besok</h2>

<table border="1" cellpadding="10" style="background:white; width:100%;">
    <tr style="background:#fef9c3;">
        <th>User</th>
        <th>Buku</th>
        <th>Status</th>
    </tr>

    @forelse($jatuhTempo as $p)
    <tr>
        <td>{{ $p->user->name ?? '-' }}</td>
        <td>{{ $p->buku->judul ?? '-' }}</td>
        <td style="color:orange;font-weight:bold;">
            Besok jatuh tempo
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="3" style="text-align:center;">
            Tidak ada yang jatuh tempo besok
        </td>
    </tr>
    @endforelse
</table>

@endsection