@extends('admin.layout')

@section('title', 'Ringkasan')
@section('breadcrumb', 'Ringkasan')

@section('content')
<div class="admin-heading"><div><h1>Ringkasan operasional</h1><p>Data kereta, stasiun, dan kiriman yang tercatat.</p></div><span class="admin-date">{{ now()->translatedFormat('l, d F Y') }}</span></div>
<div class="admin-stats">
    <article class="admin-stat"><div class="admin-stat-top"><span>Kereta terdaftar</span><i class="admin-stat-icon">↗</i></div><strong>{{ number_format($trainCount) }}</strong><small>Nomor kereta dalam database</small></article>
    <article class="admin-stat"><div class="admin-stat-top"><span>Stasiun</span><i class="admin-stat-icon">⌖</i></div><strong>{{ number_format($stationCount) }}</strong><small>Lokasi dengan data koordinat</small></article>
    <article class="admin-stat"><div class="admin-stat-top"><span>Kiriman</span><i class="admin-stat-icon">▤</i></div><strong>{{ number_format($shipmentCount) }}</strong><small>Nomor resi/BTT tercatat</small></article>
    <article class="admin-stat"><div class="admin-stat-top"><span>Dalam perjalanan</span><i class="admin-stat-icon">◷</i></div><strong>{{ number_format($inTransitCount) }}</strong><small>Sesuai status yang tercatat</small></article>
</div>
<div class="admin-columns">
    <section class="admin-card"><div class="admin-card-head"><h2>Status kereta</h2><a href="{{ route('admin.trains') }}">Lihat data kereta →</a></div><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>NOMOR</th><th>NAMA</th><th>STATUS</th><th>KOORDINAT</th></tr></thead><tbody>@forelse($trains as $train)<tr><td><strong>{{ $train->TrainNumber }}</strong></td><td>{{ $train->TrainName }}</td><td>{{ $train->Status ?: 'Belum diperbarui' }}</td><td>@if($train->Latitude !== null && $train->Longitude !== null) Tersimpan · bukan GPS live @else Belum ada @endif</td></tr>@empty<tr><td colspan="4" class="admin-empty">Data kereta belum tersedia.</td></tr>@endforelse</tbody></table></div></section>
    <section class="admin-card"><div class="admin-card-head"><h2>Kiriman terbaru</h2><a href="{{ route('admin.shipments') }}">Lihat semua kiriman →</a></div><div class="admin-side-list">@forelse($shipments as $shipment)<div class="admin-side-item"><div><b>{{ $shipment->TransactionNumber }}</b><small>{{ $shipment->OriginStation }} → {{ $shipment->DestinationStation }}</small></div><span>{{ $shipment->TrainNumber ?: 'Belum ada KA' }}</span></div>@empty<div class="admin-empty">Belum ada data kiriman.</div>@endforelse</div><div class="admin-help">Koordinat manual bukan posisi GPS langsung. Pastikan koordinat sudah diverifikasi sebelum disimpan.</div></section>
</div>
@endsection
