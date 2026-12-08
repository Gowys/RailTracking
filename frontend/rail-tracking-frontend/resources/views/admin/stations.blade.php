@extends('admin.layout')

@section('title', 'Stasiun')
@section('breadcrumb', 'Stasiun')

@section('content')
<div class="admin-heading"><div><h1>Data stasiun</h1><p>{{ $stations->count() }} stasiun dengan titik koordinat.</p></div><label class="admin-search-label" for="station-search">Cari stasiun<input class="admin-search" id="station-search" type="search" placeholder="Kode atau nama stasiun"></label></div>
<section class="admin-card"><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>KODE</th><th>NAMA STASIUN</th><th>LATITUDE</th><th>LONGITUDE</th></tr></thead><tbody>@forelse($stations as $station)<tr class="admin-station-row" data-search="{{ strtolower($station->StationCode.' '.$station->StationName) }}"><td><strong>{{ $station->StationCode }}</strong></td><td>{{ $station->StationName }}</td><td>{{ number_format((float)$station->Latitude, 6) }}</td><td>{{ number_format((float)$station->Longitude, 6) }}</td></tr>@empty<tr><td colspan="4" class="admin-empty">Data stasiun belum tersedia.</td></tr>@endforelse</tbody></table></div></section>
<div class="admin-empty" id="station-no-results" hidden>Tidak ada stasiun yang cocok.</div>
<script>document.getElementById('station-search').addEventListener('input',e=>{let n=0;document.querySelectorAll('.admin-station-row').forEach(r=>{const m=r.dataset.search.includes(e.target.value.trim().toLowerCase());r.hidden=!m;if(m)n++});document.getElementById('station-no-results').hidden=n>0})</script>
@endsection
