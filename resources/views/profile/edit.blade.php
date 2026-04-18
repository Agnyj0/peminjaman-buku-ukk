@extends('layouts.user')

@section('content')

<div style="max-width:600px; margin:auto;">

    <h2 style="margin-bottom:20px;">👤 Profil Saya</h2>

    {{-- CARD --}}
    <div style="
        background:white;
        padding:25px;
        border-radius:12px;
        box-shadow:0 4px 15px rgba(0,0,0,0.1);
    ">

        {{-- INFO --}}
        <div style="margin-bottom:20px;">
            <p><b>Nama:</b> {{ auth()->user()->name }}</p>
            <p><b>Email:</b> {{ auth()->user()->email }}</p>
            <p><b>Role:</b> {{ auth()->user()->role }}</p>
        </div>

        <hr style="margin:15px 0;">

        {{-- FORM --}}
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <label>Nama</label>
            <input type="text" name="name" value="{{ auth()->user()->name }}"
                style="width:100%; padding:10px; margin:5px 0 15px; border-radius:6px; border:1px solid #ccc;">

            <label>Email</label>
            <input type="email" name="email" value="{{ auth()->user()->email }}"
                style="width:100%; padding:10px; margin:5px 0 15px; border-radius:6px; border:1px solid #ccc;">

            <button style="
                background:#16a34a;
                color:white;
                padding:10px 15px;
                border:none;
                border-radius:6px;
                cursor:pointer;
            ">
                💾 Update Profil
            </button>
        </form>

        <hr style="margin:20px 0;">

        {{-- LOGOUT --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button style="
                background:#dc2626;
                color:white;
                padding:10px 15px;
                border:none;
                border-radius:6px;
                cursor:pointer;
                width:100%;
            ">
                🚪 Logout
            </button>
        </form>

    </div>

</div>

@endsection