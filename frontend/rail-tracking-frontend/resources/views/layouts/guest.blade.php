<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'RailTrack') }} · Akun</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/railtrack.css') }}?v=20261208-ux8">
    <link rel="stylesheet" href="{{ asset('assets/css/auth-admin.css') }}?v=20261208-ux8">
</head>
<body class="auth-page">
    <main class="auth-frame">
        <section class="auth-visual">
            <a href="{{ route('home') }}" class="auth-brand"><img src="{{ asset('assets/images/kailogistikwarna.png') }}" alt="KAI Logistik"><span></span><b>RAILTRACK</b></a>
            <div class="auth-visual-copy">
                <span class="auth-kicker">AKUN RAILTRACK</span>
                <h1>Informasi perjalanan<br><em>dalam satu tempat.</em></h1>
                <p>Masuk untuk mengelola akun atau mengakses fitur sesuai peran Anda.</p>
            </div>
            <div class="auth-route-art" aria-hidden="true"><span class="route-path"></span><i class="route-point point-a"></i><i class="route-point point-b"></i><i class="route-point point-c"></i><span class="route-train">K</span></div>
            <div class="auth-visual-footer"><span>ispossible!</span><span>RAIL LOGISTICS PLATFORM</span></div>
        </section>
        <section class="auth-panel">
            <a href="{{ route('home') }}" class="auth-mobile-brand"><img src="{{ asset('assets/images/kailogistikwarna.png') }}" alt="KAI Logistik"></a>
            <a href="{{ route('home') }}" class="auth-back">← Kembali ke pelacakan</a>
            <div class="auth-slot">{{ $slot }}</div>
            <p class="auth-security"><span>●</span> RailTrack · Sistem informasi perjalanan</p>
        </section>
    </main>
</body>
</html>
