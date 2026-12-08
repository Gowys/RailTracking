@extends('layouts.app')

@section('content')
<div class="rail-splash" id="rail-splash" role="status" aria-label="RailTrack, pelacakan kiriman KAI Logistik" aria-live="polite">
    <div class="splash-content">
        <img src="{{ asset('assets/images/kailogistikwarna.png') }}" alt="" class="splash-logo">
        <div class="splash-rail" aria-hidden="true">
            <span class="splash-track"></span>
            <svg class="splash-train" viewBox="0 0 84 48" fill="none">
                <path d="M15 8C15 4.7 17.7 2 21 2h42c3.3 0 6 2.7 6 6v26H15V8Z" fill="#E86D2F"/>
                <path d="M21 9c0-1.1.9-2 2-2h38c1.1 0 2 .9 2 2v11H21V9Z" fill="#F8FAFB"/>
                <path d="M21 24h42M25 29h34" stroke="#F9D7C4" stroke-width="2" stroke-linecap="round"/>
                <circle cx="26" cy="38" r="5" fill="#18334B"/><circle cx="58" cy="38" r="5" fill="#18334B"/>
                <path d="M10 44h64" stroke="#D8E0E5" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span class="splash-station splash-station-start"></span><span class="splash-station splash-station-end"></span>
        </div>
        <strong>RAILTRACK</strong>
        <span class="splash-caption">Informasi perjalanan dan kiriman</span>
        <button class="splash-skip" type="button" id="splash-skip">Lewati</button>
    </div>
</div>
<main class="rail-shell">
    <header class="rail-nav">
        <a class="rail-brand" href="{{ url('/home') }}" aria-label="RailTrack beranda">
            <img class="brand-logo" src="{{ asset('assets/images/kailogistikwarna.png') }}" alt="KAI Logistik">
            <span class="brand-divider"></span>
            <span><strong>RAILTRACK</strong><small>LOGISTICS CONTROL</small></span>
        </a>
        <nav><a class="active" href="{{ url('/home') }}">Lacak kiriman</a><a href="{{ url('/stations') }}">Stasiun</a></nav>
        <div class="nav-right">@auth @if(auth()->user()->isAdmin())<a class="user-link" href="{{ route('admin.dashboard') }}">Admin</a>@else<a class="user-link" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>@endif @else<a class="user-link" href="{{ route('login') }}">Masuk</a>@endauth</div>
    </header>

    <section class="hero">
        <div class="hero-copy">
            <div class="eyebrow"><span></span> PELACAKAN KAI LOGISTIK</div>
            <h1>Lacak kiriman<br><em>dengan mudah.</em></h1>
            <p>Masukkan nomor resi atau BTT untuk melihat informasi kiriman. Gunakan nomor kereta untuk melihat rutenya.</p>
            <form class="search-card" action="{{ url('/home') }}" method="POST">
                @csrf
                <label for="trackingCode">NOMOR RESI, BTT, ATAU KERETA</label>
                <div class="search-row"><span class="search-icon" aria-hidden="true">⌕</span><input id="trackingCode" name="trackingCode" value="{{ old('trackingCode') }}" placeholder="Masukkan nomor resi, BTT, atau KA" autocomplete="off" aria-describedby="tracking-help @error('trackingCode') tracking-error @enderror" required><button type="submit">Lacak <span aria-hidden="true">→</span></button></div>
                <small class="search-help" id="tracking-help">Contoh nomor resi: INVCRG-BDO-07-2024-001</small>
                @error('trackingCode')<small class="field-error" id="tracking-error" role="alert">{{ $message }}</small>@enderror
            </form>
            <div class="hero-note"><span class="note-line"></span> Informasi mengikuti data yang tersedia.</div>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
            <div class="route-label label-top"><span class="tiny-station"></span><span><b>DATA RUTE</b><small>Stasiun tercatat</small></span></div>
            <svg class="route-art" viewBox="0 0 500 420" fill="none"><path d="M68 344C119 327 101 264 170 260C238 256 226 192 292 194C360 196 338 119 427 78" stroke="#E7E8E4" stroke-width="13" stroke-linecap="round"/><path d="M68 344C119 327 101 264 170 260C238 256 226 192 292 194C360 196 338 119 427 78" stroke="#E86D2F" stroke-width="2" stroke-dasharray="5 9" stroke-linecap="round"/><circle cx="68" cy="344" r="9" fill="white" stroke="#E86D2F" stroke-width="4"/><circle cx="170" cy="260" r="7" fill="white" stroke="#AEB1AB" stroke-width="3"/><circle cx="292" cy="194" r="7" fill="white" stroke="#AEB1AB" stroke-width="3"/><circle cx="427" cy="78" r="9" fill="white" stroke="#E86D2F" stroke-width="4"/><g transform="translate(254 140) rotate(-36)"><rect x="-34" y="-25" width="68" height="50" rx="16" fill="#E86D2F"/><rect x="-24" y="-14" width="48" height="17" rx="7" fill="#FFF9F1"/><path d="M-21 11H21" stroke="#F6C7A4" stroke-width="3"/><circle cx="-21" cy="22" r="4" fill="#263238"/><circle cx="21" cy="22" r="4" fill="#263238"/></g></svg>
            <div class="route-label label-bottom"><span class="tiny-station"></span><span><b>RUTE TERDAFTAR</b><small>Kereta dan stasiun</small></span></div>
            <div class="art-caption">KIRIMAN<br><strong>MELALUI KERETA</strong></div>
        </div>
    </section>
    <section class="feature-strip">
        <div class="feature-item"><span class="feature-icon" aria-hidden="true">⌖</span><div><b>Rute kereta</b><small>Lihat stasiun yang dilalui</small></div></div>
        <div class="feature-item"><span class="feature-icon" aria-hidden="true">◷</span><div><b>Status kiriman</b><small>Cek informasi yang tersedia</small></div></div>
        <div class="feature-item"><span class="feature-icon" aria-hidden="true">▤</span><div><b>Data stasiun</b><small>Temukan stasiun di jaringan</small></div></div>
    </section>
    <footer class="rail-footer"><span>RAILTRACK <span class="footer-muted">· Informasi perjalanan dan kiriman</span></span><a href="https://kailogistik.id/layanan/kalog-express/cek-resi" target="_blank" rel="noopener">Cek resi KAI Logistik ↗</a></footer>
</main>
<script>
(() => {
    const splash = document.getElementById('rail-splash');
    if (!splash) return;
    try {
        if (sessionStorage.getItem('railtrack-splash-seen')) { splash.remove(); return; }
        sessionStorage.setItem('railtrack-splash-seen', '1');
    } catch (_) {}
    const closeSplash = () => {
        if (!splash.isConnected) return;
        splash.classList.add('is-closing');
        window.setTimeout(() => splash.remove(), 350);
    };
    document.getElementById('splash-skip')?.addEventListener('click', closeSplash);
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.setTimeout(closeSplash, reducedMotion ? 650 : 1650);
})();
</script>
@endsection
