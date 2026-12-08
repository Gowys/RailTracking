<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil akun · {{ config('app.name', 'RailTrack') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/railtrack.css') }}?v=20261208-ux8">
    <link rel="stylesheet" href="{{ asset('assets/css/auth-admin.css') }}?v=20261208-ux8">
</head>
<body class="account-page">
    <div class="account-shell">
        <header class="account-header">
            <a class="account-brand" href="{{ route('home') }}" aria-label="RailTrack beranda">
                <img src="{{ asset('assets/images/kailogistikwarna.png') }}" alt="KAI Logistik">
                <span class="brand-divider" aria-hidden="true"></span>
                <span><strong>RAILTRACK</strong><small>DATA PERJALANAN</small></span>
            </a>
            <nav class="account-nav" aria-label="Navigasi akun">
                <a href="{{ route('home') }}">Pelacakan</a>
                @if(auth()->user()->isAdmin())<a href="{{ route('admin.dashboard') }}">Panel admin</a>@endif
            </nav>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="account-logout" type="submit">Keluar</button>
            </form>
        </header>
        @isset($header)
            <div class="account-title">{{ $header }}</div>
        @endisset
        {{ $slot }}
        <footer class="account-footer">RailTrack <span>· Profil dan keamanan akun</span></footer>
    </div>
</body>
</html>
