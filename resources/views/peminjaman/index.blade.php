@extends('layouts.user')

@section('content')

<div style="max-width:1000px; margin:20px auto; font-family:Arial, sans-serif;">

    <h2 style="margin-bottom:20px;">Riwayat Peminjaman</h2>

    <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 8px 20px rgba(0,0,0,0.08);">

        <table style="width:100%; border-collapse:collapse;">

            <thead>
                <tr style="background:#f1f5f9;">
                    <th style="padding:12px; text-align:left;">Buku</th>
                    <th style="padding:12px; text-align:left;">Tanggal Pinjam</th>
                    <th style="padding:12px; text-align:left;">Batas Kembali</th>
                    <th style="padding:12px; text-align:left;">Status</th>
                    <th style="padding:12px; text-align:left;">Denda</th>
                    <th style="padding:12px; text-align:left;">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($data as $d)
                <tr style="border-bottom:1px solid #eee;">

                    <td style="padding:12px;">
                        {{ $d->buku->judul }}
                    </td>

                    <td style="padding:12px;">
                        {{ $d->tanggal_pinjam }}
                    </td>

                    <td style="padding:12px;">
                        {{ $d->tanggal_kembali }}
                    </td>

                    <td style="padding:12px;">

                        @if($d->status == 'dipinjam')
                            <span style="background:#fff3cd; color:#856404; padding:4px 10px; border-radius:20px; font-size:12px;">
                                Dipinjam
                            </span>
                        @else
                            <span style="background:#d4edda; color:#155724; padding:4px 10px; border-radius:20px; font-size:12px;">
                                Dikembalikan
                            </span>
                        @endif

                    </td>

                    <td style="padding:12px;">
                        Rp {{ number_format($d->denda) }}
                    </td>

                    {{-- ACTION --}}
                    <td style="padding:12px;">

                        @if($d->status == 'dipinjam')

                            <form action="{{ route('peminjaman.kembalikan', $d->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <button type="submit" style="
                                    background:#ff9800;
                                    color:white;
                                    padding:6px 12px;
                                    border:none;
                                    border-radius:6px;
                                    cursor:pointer;
                                ">
                                    Kembalikan
                                </button>
                            </form>

                        @else

                            <span style="color:gray; font-size:12px;">
                                -
                            </span>

                        @endif

                    </td>

                </tr>

            @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:20px; color:#777;">
                        Belum ada riwayat peminjaman
                    </td>
                </tr>
            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection