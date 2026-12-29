<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Beranda') - Pantai Pannori</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app">
    @include('partials.sidebar')

    <div class="main">
        <header class="topbar">
            <div>
                <h1>@yield('judul', 'Beranda')</h1>
                <p>@yield('subjudul')</p>
            </div>
            <div class="topbar-user">
                <span class="role-pill">{{ auth()->user()->role }}</span>
                <span class="avatar" aria-hidden="true">{{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span>
                <span class="user-text">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Petugas loket' }}</small>
                </span>
            </div>
        </header>

        <main class="page">
            @include('partials.flash')
            @yield('konten')
        </main>

        <footer class="footer">&copy; {{ date('Y') }} Kawasan Wisata Pantai Pannori, Kabupaten Luwu</footer>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
@stack('skrip')
</body>
</html>
