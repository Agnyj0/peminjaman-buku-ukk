@extends('layouts.admin')

@section('content')

<div style="max-width:1100px; margin:auto; font-family:Arial, sans-serif;">

    <h2 style="margin-bottom:15px;">Laporan Peminjaman</h2>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('admin.laporan') }}"
          style="display:flex; gap:10px; align-items:center; margin-bottom:15px;">

        <input type="date" name="dari" value="{{ request('dari') }}"
               style="padding:8px; border:1px solid #ccc; border-radius:6px;">

        <input type="date" name="sampai" value="{{ request('sampai') }}"
               style="padding:8px; border:1px solid #ccc; border-radius:6px;">

        <button type="submit"
                style="padding:8px 14px; background:#2563eb; color:white; border:none; border-radius:6px;">
            Filter
        </button>

        <a href="{{ route('admin.laporan') }}"
           style="padding:8px 14px; background:#e5e7eb; color:black; border-radius:6px; text-decoration:none;">
            Reset
        </a>

    </form>

    {{-- EXPORT --}}
    <div style="margin-bottom:15px; display:flex; gap:10px;">

        <a href="{{ route('admin.laporan.pdf', request()->all()) }}"
           style="padding:8px 14px; background:#ef4444; color:white; border-radius:6px; text-decoration:none;">
            PDF
        </a>

        <a href="{{ route('admin.laporan.excel', request()->all()) }}"
           style="padding:8px 14px; background:#22c55e; color:white; border-radius:6px; text-decoration:none;">
            Excel
        </a>

    </div>

    {{-- TABLE --}}
    <div style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 6px 18px rgba(0,0,0,0.08);">

        <table style="width:100%; border-collapse:collapse;">

            <thead style="background:#f3f4f6;">
                <tr>
                    <th style="padding:12px; text-align:left;">User</th>
                    <th style="padding:12px; text-align:left;">Buku</th>
                    <th style="padding:12px;">Pinjam</th>
                    <th style="padding:12px;">Kembali</th>
                    <th style="padding:12px;">Status</th>
                    <th style="padding:12px;">Denda</th>
                    <th style="padding:12px;">Bayar</th>
                </tr>
            </thead>

            <tbody>

            @forelse($data as $p)
                <tr style="border-bottom:1px solid #eee;">

                    <td style="padding:12px;">
                        {{ $p->user->name }}
                    </td>

                    <td style="padding:12px;">
                        {{ $p->buku->judul }}
                    </td>

                    <td style="padding:12px;">
                        {{ $p->tanggal_pinjam }}
                    </td>

                    <td style="padding:12px;">
                        {{ $p->tanggal_kembali }}
                    </td>

                    <td style="padding:12px;">
                        <span style="
                            padding:4px 10px;
                            border-radius:20px;
                            font-size:12px;
                            background:{{ $p->status == 'dipinjam' ? '#fef3c7' : '#d1fae5' }};
                            color:#333;
                        ">
                            {{ $p->status_display }}
                        </span>
                    </td>

                    <td style="padding:12px;">
                        Rp {{ number_format($p->denda_realtime) }}
                    </td>

                    <td style="padding:12px;">
                        <span style="
                            padding:4px 10px;
                            border-radius:20px;
                            font-size:12px;
                            background:{{ $p->status_pembayaran == 'lunas' ? '#dcfce7' : '#fee2e2' }};
                            color:#333;
                        ">
                            {{ $p->status_bayar_fix }}
                        </span>
                    </td>

                </tr>

            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:20px; color:#777;">
                        Tidak ada data laporan
                    </td>
                </tr>
            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection