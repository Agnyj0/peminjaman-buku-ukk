<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            display: flex;
            background: #f3f4f6;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #1f2937, #111827);
            color: white;
            padding: 25px 20px;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 25px;
            letter-spacing: 1px;
            color: #ffffff;
        }

        .sidebar a {
            display: block;
            color: #d1d5db;
            text-decoration: none;
            padding: 10px 12px;
            margin: 6px 0;
            border-radius: 8px;
            transition: 0.2s;
            font-size: 14px;
        }

        .sidebar a:hover {
            background: #374151;
            color: #ffffff;
            transform: translateX(4px);
        }

        /* CONTENT */
        .content {
            margin-left: 240px;
            padding: 25px;
            width: 100%;
            min-height: 100vh;
        }

        /* CARD STYLE OPTIONAL */
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 180px;
            }

            .content {
                margin-left: 180px;
            }
        }
    </style>

</head>
<body>

    <div class="sidebar">
        <h2>ADMIN PANEL</h2>

        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/users">Users</a>
        <a href="/admin/buku">Buku</a>
        <a href="/admin/peminjaman">Peminjaman</a>
        <a href="/admin/laporan">Laporan</a>

        <hr style="margin:15px 0; border:0; border-top:1px solid #374151;">

        <a href="/dashboard">↩ Ke User</a>
    </div>

    <div class="content">
        @yield('content')
    </div>

</body>
</html>