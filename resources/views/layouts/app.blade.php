<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PerpusApp') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background: linear-gradient(to bottom right, #f8f9fa, #eef1f5);
        }

        .app-container {
            min-height: 100vh;
        }

        .main-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        header {
            border-bottom: 1px solid #eee;
        }

        .content-wrapper {
            max-width: 1200px;
            margin: auto;
        }
    </style>
</head>

<body class="antialiased">

    <div class="app-container">

        <!-- NAVBAR -->
        <div class="shadow-sm bg-white">
            @include('layouts.navigation')
        </div>

        <!-- HEADER -->
        @isset($header)
            <header class="bg-white">
                <div class="content-wrapper py-4 px-4 sm:px-6 lg:px-8">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ $header }}
                    </h2>
                </div>
            </header>
        @endisset

        <!-- MAIN CONTENT -->
        <main class="py-6 px-3 sm:px-6 lg:px-8">
            <div class="content-wrapper">
                <div class="main-card">
                    @yield('content')
                </div>
            </div>
        </main>

    </div>

</body>
</html>