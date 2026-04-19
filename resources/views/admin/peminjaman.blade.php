@extends('layouts.admin')

@section('content')

<div style="max-width:1200px; margin:auto; font-family:Inter, Arial, sans-serif;">

    {{-- HEADER --}}
    <div style="margin-bottom:20px;">
        <h1 style="margin:0;">Data Peminjaman</h1>
    </div>

    {{-- CARD TABLE --}}
    <div style="
        background:white;
        border-radius:16px;
        box-shadow:0 10px 25px rgba(0,0,0,0.06);
        overflow:hidden;
    ">

        <table style="width:100%; border-collapse:collapse;">

            {{-- HEADER TABLE --}}
            <thead>
                <tr style="background:#f9fafb;">
                    <th style="padding:14px; text-align:left;">No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($peminjaman as $p)

            <tr style="border-bottom:1px solid #f3f4f6;">

                <td style="padding:14px;">
                    {{ $loop->iteration }}
                </td>

                <td>
                    <b>{{ $p->user->name }}</b>
                </td>

                <td>
                    {{ $p->buku->judul }}
                </td>

                <td style="color:#6b7280;">
                    {{ $p->tanggal_pinjam }}
                </td>

                <td style="color:#6b7280;">
                    {{ $p->tanggal_kembali }}
                </td>

                <td>

                    @if($p->status == 'dipinjam')
                        <span style="
                            background:#fef3c7;
                            color:#92400e;
                            padding:5px 10px;
                            border-radius:999px;
                            font-size:12px;
                            font-weight:600;
                        ">
                            Dipinjam
                        </span>
                    @else
                        <span style="
                            background:#dcfce7;
                            color:#166534;
                            padding:5px 10px;
                            border-radius:999px;
                            font-size:12px;
                            font-weight:600;
                        ">
                            Dikembalikan
                        </span>
                    @endif

                </td>

                <td>
                    <b style="color:#ef4444;">
                        Rp {{ number_format($p->denda) }}
                    </b>
                </td>

                <td>

                    @if($p->status == 'dipinjam')

                        <form action="{{ route('admin.peminjaman.update', $p->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <button type="submit" style="
                                background:#2563eb;
                                color:white;
                                border:none;
                                padding:7px 12px;
                                border-radius:10px;
                                cursor:pointer;
                                font-size:12px;
                            ">
                                Kembalikan
                            </button>
                        </form>

                    @else

                        <span style="color:#9ca3af; font-size:12px;">
                            -
                        </span>

                    @endif

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="8" style="text-align:center; padding:20px; color:#9ca3af;">
                    Tidak ada data peminjaman
                </td>
            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection