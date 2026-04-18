@extends('layouts.user')

@section('content')

<h2>🔔 Notifikasi</h2>

@if($notif->count() == 0)
    <p>Tidak ada notifikasi</p>
@else

    @foreach($notif as $n)
        <div style="background:#fff3cd; padding:15px; margin-bottom:10px; border-radius:8px;">
            ⚠️ Buku <b>{{ $n->buku->judul }}</b> akan jatuh tempo pada 
            <b>{{ $n->tanggal_kembali }}</b>
        </div>
    @endforeach

@endif

@endsection