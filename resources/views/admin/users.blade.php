@extends('layouts.admin')

@section('content')

<h1>Data User</h1>

{{-- SEARCH ENGINE --}}
<form method="GET" action="{{ route('admin.users') }}"
      style="margin:15px 0; display:flex; gap:10px;">

    <input type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Cari nama, email, role..."
        style="padding:8px; width:250px; border:1px solid #ccc; border-radius:6px;">

    <button type="submit"
        style="padding:8px 14px; background:#2563eb; color:white; border:none; border-radius:6px;">
        Search
    </button>

    @if(request('search'))
        <a href="{{ route('admin.users') }}"
           style="padding:8px 14px; background:#ef4444; color:white; border-radius:6px; text-decoration:none;">
            Reset
        </a>
    @endif

</form>

{{-- TABLE --}}
<table border="1" cellpadding="10" style="background:white; width:100%;">

    <tr style="background:#e5e7eb;">
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
    </tr>

    @forelse($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>

            @if($user->role == 'admin')
                <span style="padding:3px 8px; background:#fecaca; color:red; border-radius:5px;">
                    Admin
                </span>
            @else
                <span style="padding:3px 8px; background:#dbeafe; border-radius:5px;">
                    User
                </span>
            @endif

        </td>
    </tr>
    @empty
    <tr>
        <td colspan="3" style="text-align:center;">
            Tidak ada data ditemukan
        </td>
    </tr>
    @endforelse

</table>

@endsection