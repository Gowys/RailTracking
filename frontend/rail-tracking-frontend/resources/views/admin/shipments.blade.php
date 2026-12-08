@extends('admin.layout')

@section('title', 'Kiriman')
@section('breadcrumb', 'Kiriman')

@section('content')
<div class="admin-heading"><div><h1>Data kiriman</h1><p>Nomor resi/BTT dan kereta yang terhubung.</p></div><form method="GET" action="{{ route('admin.shipments') }}" class="admin-search-form"><label for="shipment-search">Cari kiriman</label><input class="admin-search" id="shipment-search" name="q" type="search" value="{{ request('q') }}" placeholder="Nomor resi atau KA"><button type="submit">Cari</button>@if(request('q'))<a href="{{ route('admin.shipments') }}">Hapus pencarian</a>@endif</form></div>
<section class="admin-card"><div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>RESI / BTT</th><th>ASAL</th><th>TUJUAN</th><th>KERETA</th><th>TERCATAT</th></tr></thead><tbody>@forelse($shipments as $shipment)<tr><td><strong>{{ $shipment->TransactionNumber }}</strong></td><td>{{ $shipment->OriginStation }}</td><td>{{ $shipment->DestinationStation }}</td><td>{{ $shipment->TrainNumber ?: 'Belum ditetapkan' }}</td><td>{{ $shipment->created_at?->format('d M Y') ?: '—' }}</td></tr>@empty<tr><td colspan="5" class="admin-empty">{{ request('q') ? 'Tidak ada kiriman yang cocok dengan pencarian.' : 'Data kiriman belum tersedia.' }}</td></tr>@endforelse</tbody></table></div><div class="admin-pagination">{{ $shipments->links() }}</div></section>
@endsection
