@extends('layouts.user')

@section('content')

<div style="max-width:1100px; margin:20px auto; font-family:Arial, sans-serif;">

    <h1 style="margin-bottom:5px;">Dashboard User</h1>
    <p style="color:#666; margin-bottom:25px;">
        Halo, <b>{{ $user->name }}</b>
    </p>

    <!-- CARD SUMMARY -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:20px; margin-bottom:30px;">

        <div style="background:linear-gradient(135deg,#4CAF50,#2E7D32); color:white; padding:20px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.1);">
            <div style="font-size:14px; opacity:0.9;">Sedang Dipinjam</div>
            <div style="font-size:32px; font-weight:bold; margin-top:10px;">
                {{ $dipinjam }}
            </div>
        </div>

        <div style="background:linear-gradient(135deg,#2196F3,#1565C0); color:white; padding:20px; border-radius:15px; box-shadow:0 8px 20px rgba(0,0,0,0.1);">
            <div style="font-size:14px; opacity:0.9;">Selesai</div>
            <div style="font-size:32px; font-weight:bold; margin-top:10px;">
                {{ $selesai }}
            </div>
        </div>

    </div>

    <!-- TABLE CARD -->
    <div style="background:white; border-radius:15px; padding:20px; box-shadow:0 8px 20px rgba(0,0,0,0.08);">

        <h3 style="margin-bottom:15px;">Riwayat Peminjaman</h3>

        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; min-width:700px;">

                <thead>
                    <tr style="background:#f5f5f5; text-align:left;">
                        <th style="padding:12px;">Buku</th>
                        <th style="padding:12px;">Tanggal Pinjam</th>
                        <th style="padding:12px;">Kembali</th>
                        <th style="padding:12px;">Status</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($peminjaman as $p)
                    <tr style="border-bottom:1px solid #eee;">

                        <td style="padding:12px;">
                            {{ $p->buku->judul ?? '-' }}
                        </td>

                        <td style="padding:12px;">
                            {{ $p->tanggal_pinjam }}
                        </td>

                        <!-- FIXED: tanggal sesuai status -->
                        <td style="padding:12px;">
                            {{ $p->status == 'dikembalikan' 
                                ? $p->tanggal_dikembalikan 
                                : $p->tanggal_kembali }}
                        </td>

                        <td style="padding:12px;">

                            @if($p->status == 'dipinjam')
                                <span style="padding:5px 10px; background:#fff3cd; color:#856404; border-radius:20px; font-size:12px;">
                                    Dipinjam
                                </span>
                            @else
                                <span style="padding:5px 10px; background:#d4edda; color:#155724; border-radius:20px; font-size:12px;">
                                    Dikembalikan
                                </span>
                            @endif

                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; padding:20px; color:#777;">
                            Belum ada peminjaman
                        </td>
                    </tr>
                @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection