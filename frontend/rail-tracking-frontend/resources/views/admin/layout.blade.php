<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · RailTrack</title>
    <link rel="stylesheet" href="{{ asset('assets/css/railtrack.css') }}?v=20261208-ux8">
    <link rel="stylesheet" href="{{ asset('assets/css/auth-admin.css') }}?v=20261208-ux8">
</head>
<body class="admin-page">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a class="admin-logo" href="{{ route('admin.dashboard') }}"><img src="{{ asset('assets/images/kailogistikwarna.png') }}" alt="KAI Logistik"><span>CONTROL</span></a>
        <div class="admin-label">RUANG KERJA</div>
        <nav class="admin-nav">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span class="nav-symbol">▦</span> Ringkasan</a>
            <a class="{{ request()->routeIs('admin.trains*') ? 'active' : '' }}" href="{{ route('admin.trains') }}"><span class="nav-symbol">↗</span> Kereta</a>
            <a class="{{ request()->routeIs('admin.stations') ? 'active' : '' }}" href="{{ route('admin.stations') }}"><span class="nav-symbol">⌖</span> Stasiun</a>
            <a class="{{ request()->routeIs('admin.shipments') ? 'active' : '' }}" href="{{ route('admin.shipments') }}"><span class="nav-symbol">▤</span> Kiriman</a>
        </nav>
        <div class="admin-sidebar-bottom"><a href="{{ route('home') }}">← Lihat halaman pelacakan</a><form method="POST" action="{{ route('logout') }}">@csrf<button class="admin-logout" type="submit">Keluar dari akun</button></form></div>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar"><span class="admin-breadcrumb">RailTrack <span> / </span> @yield('breadcrumb', 'Admin')</span><div class="admin-user"><span class="admin-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><span>{{ auth()->user()->name }}<small class="admin-user-role">Administrator</small></span><form method="POST" action="{{ route('logout') }}">@csrf<button class="admin-topbar-logout" type="submit">Keluar</button></form></div></header>
        <section class="admin-content">
            @if(session('status'))<div class="admin-flash">{{ session('status') }}</div>@endif
            @if($errors->any())<div class="admin-flash admin-flash-error" role="alert">Simpan belum berhasil. Periksa pesan pada formulir.</div>@endif
            @yield('content')
        </section>
    </main>
</div>
</body>
</html>
