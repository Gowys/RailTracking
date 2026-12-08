@extends('layouts.app')

@section('content')
<main class="shipment-track-page">
    <header class="rail-nav">
        <a class="rail-brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('assets/images/kailogistikwarna.png') }}" alt="KAI Logistik"><span class="brand-divider"></span><span><strong>RAILTRACK</strong><small>LOGISTICS CONTROL</small></span></a>
        <nav><a class="active" href="{{ route('home') }}">Lacak kiriman</a><a href="{{ route('stations') }}">Stasiun</a></nav>
        <div class="nav-right"><a class="user-link" href="{{ route('home') }}">Pelacakan baru</a></div>
    </header>
    <section class="shipment-head"><a class="back-link" href="{{ route('home') }}">← Kembali ke pelacakan</a><div class="eyebrow"><span></span> STATUS KIRIMAN</div><h1>Informasi kiriman</h1><p>Berikut data yang tersedia untuk nomor resi ini.</p></section>
    <section class="shipment-grid">
        <article class="shipment-card"><div class="shipment-card-head"><h2>Perjalanan</h2><span class="shipment-code">{{ $shipment->TransactionNumber }}</span></div>
            <div class="shipment-route"><div class="shipment-stop"><small>STASIUN ASAL</small><strong>{{ $origin }}</strong></div><div class="shipment-arrow">→</div><div class="shipment-stop"><small>STASIUN TUJUAN</small><strong>{{ $destination }}</strong></div></div>
            <div class="shipment-status"><span class="shipment-status-icon" aria-hidden="true">i</span><span><strong>{{ $train ? 'Status kereta terkait: '.$status : 'Kereta belum ditetapkan' }}</strong><small>@if($train) Status mengikuti catatan kereta {{ $train->TrainNumber }}. Riwayat pemindaian resi belum tersedia. @else Belum ada kereta yang terhubung dengan kiriman ini. @endif</small></span></div>
            <div class="shipment-facts"><div class="shipment-fact"><small>NOMOR KERETA</small><b>{{ $train?->TrainNumber ?: 'Belum ditetapkan' }}</b></div><div class="shipment-fact"><small>TERCATAT PADA</small><b>{{ $shipment->created_at?->format('d M Y') ?: 'Belum tersedia' }}</b></div></div>
        </article>
        <aside class="shipment-card"><div class="shipment-card-head"><h2>Tentang status ini</h2></div><div class="shipment-disclaimer">Informasi di halaman ini mengikuti data resi dan kereta yang tersedia. Riwayat pemindaian dan lokasi GPS langsung belum tersedia untuk kiriman ini.</div>@if($train)<div class="shipment-card-head"><h2>Rute kereta</h2><a class="shipment-admin-link" href="{{ route('tracking', $train->TrainNumber) }}">Lihat rute →</a></div>@endif</aside>
    </section>
    <footer class="rail-footer"><span>RAILTRACK <span class="footer-muted">· Informasi perjalanan dan kiriman</span></span><a href="https://kailogistik.id/layanan/kalog-express/cek-resi" target="_blank" rel="noopener">Situs resmi KAI Logistik ↗</a></footer>
</main>
@endsection
