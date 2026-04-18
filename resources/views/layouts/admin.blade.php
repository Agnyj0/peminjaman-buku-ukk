<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #1f2937;
            color: white;
            padding: 20px;
        }

        .sidebar h2 {
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            margin: 10px 0;
        }

        .sidebar a:hover {
            color: #60a5fa;
        }

        .content {
            flex: 1;
            padding: 20px;
            background: #f3f4f6;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>ADMIN</h2>

        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/users">Users</a>
        <a href="/admin/buku">Buku</a>
        <a href="/admin/peminjaman">Peminjaman</a>
        <a href="/admin/laporan">Laporan</a>

        <a href="/dashboard">Ke User</a>
    </div>

    <div class="content">
        @yield('content')
    </div>

</body>
</html>