@extends('layouts.user')

@section('content')

<div style="max-width:600px; margin:30px auto; font-family:Arial, sans-serif;">

    <h2 style="margin-bottom:20px; font-size:24px;">Profil Saya</h2>

    {{-- CARD --}}
    <div style="
        background:#fff;
        padding:25px;
        border-radius:15px;
        box-shadow:0 10px 25px rgba(0,0,0,0.08);
    ">

        {{-- INFO --}}
        <div style="margin-bottom:20px; line-height:1.8;">
            <p><b>Nama:</b> {{ auth()->user()->name }}</p>
            <p><b>Email:</b> {{ auth()->user()->email }}</p>
            <p><b>Role:</b> 
                <span style="
                    background:#eef2ff;
                    color:#3730a3;
                    padding:3px 10px;
                    border-radius:20px;
                    font-size:12px;
                ">
                    {{ auth()->user()->role }}
                </span>
            </p>
        </div>

        <hr style="border:none; border-top:1px solid #eee; margin:20px 0;">

        {{-- FORM UPDATE --}}
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <label style="font-weight:bold;">Nama</label>
            <input type="text" name="name"
                value="{{ auth()->user()->name }}"
                style="
                    width:100%;
                    padding:10px;
                    margin:8px 0 15px;
                    border-radius:8px;
                    border:1px solid #ddd;
                    outline:none;
                ">

            <label style="font-weight:bold;">Email</label>
            <input type="email" name="email"
                value="{{ auth()->user()->email }}"
                style="
                    width:100%;
                    padding:10px;
                    margin:8px 0 20px;
                    border-radius:8px;
                    border:1px solid #ddd;
                    outline:none;
                ">

            <button style="
                width:100%;
                background:linear-gradient(135deg,#22c55e,#16a34a);
                color:white;
                padding:12px;
                border:none;
                border-radius:10px;
                cursor:pointer;
                font-weight:bold;
            ">
                Update Profil
            </button>
        </form>

        <hr style="border:none; border-top:1px solid #eee; margin:25px 0;">

        {{-- LOGOUT --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf

        
        </form>

    </div>

</div>

@endsection