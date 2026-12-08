@extends('layouts.app')

@section('content')
<main class="tracking-shell station-directory">
    <header class="rail-nav">
        <a class="rail-brand" href="{{ url('/home') }}"><img class="brand-logo" src="{{ asset('assets/images/kailogistikwarna.png') }}" alt="KAI Logistik"><span class="brand-divider"></span><span><strong>RAILTRACK</strong><small>LOGISTICS CONTROL</small></span></a>
        <nav><a href="{{ url('/home') }}">Lacak kiriman</a><a class="active" href="{{ url('/stations') }}">Stasiun</a></nav>
        <div class="nav-right">@auth @if(auth()->user()->isAdmin())<a class="user-link" href="{{ route('admin.dashboard') }}">Admin</a>@else<a class="user-link" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>@endif @else<a class="user-link" href="{{ route('login') }}">Masuk</a>@endauth</div>
    </header>
    <section class="directory-heading"><div class="eyebrow"><span></span> JARINGAN KERETA</div><h1>Daftar stasiun</h1><p>Cari berdasarkan nama atau kode stasiun.</p><label class="station-search"><span aria-hidden="true">⌕</span><input id="station-search" type="search" placeholder="Nama atau kode stasiun" aria-label="Cari stasiun"><span class="station-count">{{ $stations->count() }} stasiun</span></label></section>
    <section class="station-directory-list" id="station-directory-list">
        @forelse($stations as $station)
        <article class="directory-card" data-search="{{ strtolower($station->StationName . ' ' . $station->StationCode) }}"><span class="directory-icon" aria-hidden="true">⌖</span><div class="directory-copy"><strong>{{ $station->StationName }}</strong><small>Kode stasiun · {{ $station->StationCode }}</small></div></article>
        @empty
        <div class="empty-state">Data stasiun belum tersedia.</div>
        @endforelse
    </section>
    <div class="empty-state" id="station-no-results" hidden>Tidak ada stasiun yang cocok dengan pencarian.</div>
    <footer class="rail-footer"><span>RAILTRACK <span class="footer-muted">· Rute dan status kiriman</span></span><a href="{{ url('/home') }}">Lacak perjalanan →</a></footer>
</main>
<script>
document.getElementById('station-search').addEventListener('input', (event) => {
    const query = event.target.value.trim().toLowerCase(); let visible = 0;
    document.querySelectorAll('.directory-card').forEach((card) => { const match = card.dataset.search.includes(query); card.hidden = !match; if (match) visible++; });
    document.getElementById('station-no-results').hidden = visible > 0;
});
</script>
@endsection
