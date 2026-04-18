<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>User Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- GOOGLE FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f1f5f9;
        }

        /* NAVBAR */
        .navbar {
            background: #0f172a;
            color: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-left {
            font-weight: 600;
            font-size: 18px;
        }

        .nav-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-right a {
            color: #cbd5f5;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .nav-right a:hover {
            color: white;
        }

        .active {
            color: white !important;
            font-weight: 500;
        }

        .logout-btn {
            background: #ef4444;
            border: none;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        /* CONTENT */
        .container {
            padding: 30px 50px;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        /* BUTTON */
        .btn {
            background: #2563eb;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1e40af;
        }

        .btn-danger {
            background: #ef4444;
        }

        .btn-success {
            background: #16a34a;
        }

        /* GRID */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px,1fr));
            gap: 20px;
        }

        /* BOOK CARD */
        .book-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .book-card img {
            width: 100px;
            height: 140px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .badge {
            background: red;
            color: white;
            font-size: 12px;
            padding: 3px 7px;
            border-radius: 50px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">📚 PEMINJAMAN BUKU</div>

    <div class="nav-right">
        <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="/buku-user" class="{{ request()->is('buku-user') ? 'active' : '' }}">Buku</a>
        <a href="/riwayat" class="{{ request()->is('riwayat') ? 'active' : '' }}">Riwayat</a>

        {{-- NOTIF BADGE --}}
        @php
            $notifCount = \App\Models\Peminjaman::where('user_id', auth()->id())
                ->where('status','dipinjam')
                ->whereDate('tanggal_kembali','<=', now()->addDays(2))
                ->count();
        @endphp

        <a href="/notifikasi" class="{{ request()->is('notifikasi') ? 'active' : '' }}">
            Notifikasi 
            @if($notifCount > 0)
                <span class="badge">{{ $notifCount }}</span>
            @endif
        </a>

        <a href="/profile">Akun</a>

        <span>{{ auth()->user()->name }}</span>

        <form action="/logout" method="POST">
            @csrf
            <button class="logout-btn">Logout</button>
        </form>
    </div>
</div>

<!-- CONTENT -->
<div class="container">
    @yield('content')
</div>

</body>
</html>