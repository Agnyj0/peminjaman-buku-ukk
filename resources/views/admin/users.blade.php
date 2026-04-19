@extends('layouts.admin')

@section('content')

<div style="max-width:1100px; margin:auto; font-family:Inter, Arial, sans-serif;">

    {{-- HEADER --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">

        <div>
            <h1 style="margin:0;">Data User</h1>
        </div>

        {{-- SEARCH --}}
        <form method="GET" action="{{ route('admin.users') }}" style="display:flex; gap:10px;">
            <input type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama, email, role..."
                style="
                    padding:10px 14px;
                    width:260px;
                    border:1px solid #e5e7eb;
                    border-radius:12px;
                    outline:none;
                    box-shadow:0 2px 10px rgba(0,0,0,0.04);
                ">

            <button style="
                padding:10px 16px;
                background:linear-gradient(135deg,#3b82f6,#2563eb);
                color:white;
                border:none;
                border-radius:12px;
                cursor:pointer;
                box-shadow:0 4px 12px rgba(37,99,235,0.25);
            ">
                Search
            </button>

            @if(request('search'))
                <a href="{{ route('admin.users') }}"
                   style="padding:10px 12px; color:#ef4444; font-weight:500;">
                    Reset
                </a>
            @endif
        </form>

    </div>

    {{-- CARD TABLE --}}
    <div style="
        background:white;
        border-radius:16px;
        padding:10px;
        box-shadow:0 10px 25px rgba(0,0,0,0.06);
        overflow:hidden;
    ">

        <table style="width:100%; border-collapse:collapse;">

            <thead>
                <tr style="background:#f9fafb;">
                    <th style="padding:14px; text-align:left;">Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>

            @forelse($users as $user)
            <tr style="border-bottom:1px solid #f3f4f6;">

                <td style="padding:14px;">
                    <b>{{ $user->name }}</b>
                </td>

                <td style="color:#6b7280;">
                    {{ $user->email }}
                </td>

                <td>

                    @if($user->role == 'admin')
                        <span style="
                            background:#fee2e2;
                            color:#b91c1c;
                            padding:5px 12px;
                            border-radius:999px;
                            font-size:12px;
                            font-weight:600;
                        ">
                            Admin
                        </span>
                    @else
                        <span style="
                            background:#dbeafe;
                            color:#1d4ed8;
                            padding:5px 12px;
                            border-radius:999px;
                            font-size:12px;
                            font-weight:600;
                        ">
                            User
                        </span>
                    @endif

                </td>

            </tr>
            @empty

            <tr>
                <td colspan="3" style="text-align:center; padding:20px; color:#9ca3af;">
                    Tidak ada data ditemukan
                </td>
            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection