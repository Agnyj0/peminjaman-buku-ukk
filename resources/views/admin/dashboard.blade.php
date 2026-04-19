@extends('layouts.admin')

@section('content')

<div style="max-width:1200px; margin:auto; font-family:Inter, Arial, sans-serif;">

    {{-- HEADER --}}
    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:25px;
        gap:15px;
        flex-wrap:wrap;
    ">

        <div>
            <h1 style="margin:0; font-size:28px;">Admin Dashboard</h1>
            <p style="margin:5px 0; color:#6b7280;">
                Welcome back, <b style="color:#111;">{{ $admin->name }}</b>
            </p>
        </div>

        {{-- SEARCH --}}
        <form method="GET" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">

            <input type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search anything..."
                style="
                    padding:10px 14px;
                    border:1px solid #e5e7eb;
                    border-radius:12px;
                    width:260px;
                    outline:none;
                    box-shadow:0 2px 10px rgba(0,0,0,0.04);
                "
            >

            <button style="
                background:linear-gradient(135deg,#3b82f6,#2563eb);
                color:white;
                padding:10px 16px;
                border:none;
                border-radius:12px;
                cursor:pointer;
                box-shadow:0 4px 12px rgba(37,99,235,0.3);
            ">
                Search
            </button>

            @if(request('search'))
                <a href="{{ route('admin.dashboard') }}"
                   style="color:#ef4444; font-weight:500; text-decoration:none;">
                    Reset
                </a>
            @endif
        </form>

        {{-- LOGOUT --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                style="
                    background:linear-gradient(135deg,#ef4444,#dc2626);
                    color:white;
                    padding:10px 16px;
                    border:none;
                    border-radius:12px;
                    cursor:pointer;
                    box-shadow:0 4px 12px rgba(239,68,68,0.3);
                ">
                Logout
            </button>

        </form>

    </div>

    {{-- STATS --}}
    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
        gap:18px;
        margin-bottom:30px;
    ">

        <div style="background:white; padding:18px; border-radius:16px; box-shadow:0 10px 20px rgba(0,0,0,0.06);">
            <div style="color:#6b7280; font-size:13px;">Total Buku</div>
            <div style="font-size:28px; font-weight:bold;">{{ $totalBuku }}</div>
        </div>

        <div style="background:white; padding:18px; border-radius:16px; box-shadow:0 10px 20px rgba(0,0,0,0.06);">
            <div style="color:#6b7280; font-size:13px;">Total User</div>
            <div style="font-size:28px; font-weight:bold;">{{ $totalUser }}</div>
        </div>

        <div style="background:white; padding:18px; border-radius:16px; box-shadow:0 10px 20px rgba(0,0,0,0.06);">
            <div style="color:#6b7280; font-size:13px;">Total Peminjaman</div>
            <div style="font-size:28px; font-weight:bold;">{{ $totalPeminjaman }}</div>
        </div>

        <div style="background:#e0f2fe; padding:18px; border-radius:16px; box-shadow:0 10px 20px rgba(0,0,0,0.06);">
            <div style="color:#0369a1; font-size:13px;">Aktif</div>
            <div style="font-size:28px; font-weight:bold;">{{ $peminjamanAktif }}</div>
        </div>

        <div style="background:#fee2e2; padding:18px; border-radius:16px; box-shadow:0 10px 20px rgba(0,0,0,0.06);">
            <div style="color:#b91c1c; font-size:13px;">Terlambat</div>
            <div style="font-size:28px; font-weight:bold;">{{ $terlambat }}</div>
        </div>

        <div style="background:#ecfdf5; padding:18px; border-radius:16px; box-shadow:0 10px 20px rgba(0,0,0,0.06);">
            <div style="color:#047857; font-size:13px;">Total Denda</div>
            <div style="font-size:22px; font-weight:bold;">
                Rp {{ number_format($totalDenda) }}
            </div>
        </div>

    </div>

    {{-- TERLAMBAT --}}
    <div style="background:white; padding:18px; border-radius:16px; box-shadow:0 10px 25px rgba(0,0,0,0.06); margin-bottom:25px;">
        <h3 style="margin-bottom:15px;">Peminjaman Terlambat</h3>

        <table style="width:100%; border-collapse:collapse;">
            <tr style="background:#fff1f2;">
                <th style="padding:12px;">User</th>
                <th>Buku</th>
                <th>Telat</th>
                <th>Denda</th>
            </tr>

            @forelse($listTerlambat as $p)
            @php
                $telat = \Carbon\Carbon::parse($p->tanggal_kembali)->diffInDays(now());
                $denda = $telat * 1000;
            @endphp

            <tr style="border-bottom:1px solid #f3f4f6;">
                <td style="padding:12px;">{{ $p->user->name ?? '-' }}</td>
                <td>{{ $p->buku->judul ?? '-' }}</td>
                <td style="color:#ef4444; font-weight:bold;">{{ $telat }} hari</td>
                <td>Rp {{ number_format($denda) }}</td>
            </tr>

            @empty
            <tr>
                <td colspan="4" style="text-align:center; padding:15px; color:#9ca3af;">
                    Tidak ada keterlambatan
                </td>
            </tr>
            @endforelse
        </table>
    </div>

    {{-- JATUH TEMPO --}}
    <div style="background:white; padding:18px; border-radius:16px; box-shadow:0 10px 25px rgba(0,0,0,0.06);">

        <h3 style="margin-bottom:15px;">Jatuh Tempo Besok</h3>

        <table style="width:100%; border-collapse:collapse;">
            <tr style="background:#fffbeb;">
                <th style="padding:12px;">User</th>
                <th>Buku</th>
                <th>Status</th>
            </tr>

            @forelse($jatuhTempo as $p)
            <tr style="border-bottom:1px solid #f3f4f6;">
                <td style="padding:12px;">{{ $p->user->name ?? '-' }}</td>
                <td>{{ $p->buku->judul ?? '-' }}</td>
                <td style="color:#f59e0b; font-weight:bold;">
                    Segera jatuh tempo
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align:center; padding:15px; color:#9ca3af;">
                    Tidak ada data
                </td>
            </tr>
            @endforelse
        </table>

    </div>

</div>

@endsection