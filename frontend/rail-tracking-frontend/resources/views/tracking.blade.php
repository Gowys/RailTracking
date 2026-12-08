@extends('layouts.app')

@section('content')
<main class="tracking-shell" data-train-number="{{ $trainNumber }}" data-route-url="{{ url('/api/train/route/' . rawurlencode($trainNumber)) }}" data-location-url="{{ url('/api/train/location/' . rawurlencode($trainNumber)) }}">
    <header class="rail-nav tracking-nav">
        <a class="rail-brand" href="{{ url('/home') }}"><img class="brand-logo" src="{{ asset('assets/images/kailogistikwarna.png') }}" alt="KAI Logistik"><span class="brand-divider"></span><span><strong>RAILTRACK</strong><small>LOGISTICS CONTROL</small></span></a>
        <nav><a href="{{ url('/home') }}">Lacak kiriman</a><a href="{{ url('/stations') }}">Stasiun</a></nav>
        <div class="nav-right">@auth @if(auth()->user()->isAdmin())<a class="user-link" href="{{ route('admin.dashboard') }}">Admin</a>@else<a class="user-link" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>@endif @else<a class="user-link" href="{{ route('login') }}">Masuk</a>@endauth</div>
    </header>

    <section class="tracking-heading">
        <div><a class="back-link" href="{{ url('/home') }}">← Kembali ke pelacakan</a><div class="eyebrow"><span></span> RUTE KERETA</div><h1 id="train-title">{{ $train->TrainName }} <small>{{ $trainNumber }}</small></h1><p id="route-subtitle">Memuat stasiun yang dilalui…</p><span class="train-status">Status tercatat: {{ $train->Status ?: 'Belum diperbarui' }}</span></div>
        <div class="tracking-actions"><div class="live-state muted" id="live-state" role="status" aria-live="polite"><span class="state-dot"></span><span id="live-label">Memuat posisi</span></div><button id="refresh-button" class="refresh-button" type="button" aria-label="Perbarui rute dan posisi">↻ <span>Perbarui</span></button></div>
    </section>
    <section class="tracking-grid">
        <div class="map-panel"><div class="map-topline"><div><span class="map-kicker">PETA RUTE</span><strong id="map-caption">Rute perjalanan</strong></div><div class="map-legend"><span><i class="legend-route"></i>Antarstasiun</span><span><i class="legend-station"></i>Stasiun</span><span><i class="legend-train"></i>Lokasi data</span></div></div><div id="map" role="img" aria-label="Peta stasiun pada rute kereta"></div><div class="map-foot"><span id="location-detail">Data GPS belum tersedia.</span><span id="updated-at">Belum ada data GPS</span></div></div>
        <aside class="journey-panel"><div class="panel-heading"><div><span class="map-kicker">PERJALANAN</span><h2>Stasiun yang dilalui</h2></div><span class="station-count" id="station-count">—</span></div><div class="journey-summary" id="journey-summary"><span class="summary-icon">↗</span><span>Memuat rute…</span></div><div class="station-list" id="station-list"><div class="loading-row" role="status">Memuat daftar stasiun…</div></div><div class="data-note"><span class="note-info" aria-hidden="true">i</span><span>Peta menghubungkan koordinat stasiun. Garisnya bukan bentuk lintasan rel. Lokasi kereta muncul hanya jika data tersedia.</span></div></aside>
    </section>
    <footer class="rail-footer"><span>RAILTRACK <span class="footer-muted">· Rute dan status kiriman</span></span><a href="{{ url('/home') }}">Lacak kereta lain →</a></footer>
</main>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const shell = document.querySelector('.tracking-shell');
    const trainNumber = shell.dataset.trainNumber;
    const mapAvailable = typeof window.L !== 'undefined';
    const map = mapAvailable ? L.map('map', { zoomControl: false }).setView([-2.5, 118], 5) : null;
    if (mapAvailable) {
        L.control.zoom({ position: 'bottomright' }).addTo(map);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '© OpenStreetMap contributors' }).addTo(map);
    } else {
        document.getElementById('map').innerHTML = '<div class="map-unavailable" role="status">Peta tidak dapat dimuat. Daftar stasiun tetap tersedia di samping.</div>';
    }
    const routeLayer = mapAvailable ? L.layerGroup().addTo(map) : null;
    const trainIcon = mapAvailable ? L.divIcon({ className: 'train-map-marker', html: '<span>🚆</span>', iconSize: [38, 38], iconAnchor: [19, 19] }) : null;
    let trainMarker = null;
    let locationTimer = null;
    const esc = (value) => { const node = document.createElement('span'); node.textContent = value ?? ''; return node.innerHTML; };
    const setLive = (kind, label) => { document.getElementById('live-state').className = `live-state ${kind}`; document.getElementById('live-label').textContent = label; };
    const routeUrl = shell.dataset.routeUrl;
    const locationUrl = shell.dataset.locationUrl;

    async function refreshLocation() {
        try {
            const response = await fetch(locationUrl, { headers: { Accept: 'application/json' } });
            if (response.status === 404 || response.status === 503) { setLive('muted', 'GPS belum tersedia'); document.getElementById('location-detail').textContent = 'Koordinat GPS belum tersedia.'; document.getElementById('updated-at').textContent = 'Belum ada data GPS'; return; }
            if (!response.ok) throw new Error('Lokasi tidak dapat diperbarui');
            const data = await response.json();
            const lat = Number(data.latitude ?? data.Latitude), lng = Number(data.longitude ?? data.Longitude);
            if (!Number.isFinite(lat) || !Number.isFinite(lng)) throw new Error('Format koordinat tidak valid');
            if (mapAvailable) {
                if (!trainMarker) trainMarker = L.marker([lat, lng], { icon: trainIcon, zIndexOffset: 1000 }).addTo(map);
                else trainMarker.setLatLng([lat, lng]);
            }
            trainMarker?.bindPopup(`<b>Kereta ${esc(trainNumber)}</b><br>Koordinat diterima dari sumber data`);
            const storedPosition = data.source === 'database';
            const observedAt = data.observedAt ? new Date(data.observedAt) : null;
            const ageSeconds = observedAt && !Number.isNaN(observedAt.valueOf()) ? Math.max(0, (Date.now() - observedAt.getTime()) / 1000) : null;
            const freshGps = !storedPosition && !data.simulated && ageSeconds !== null && ageSeconds <= 120;
            const locationLabel = data.simulated ? 'Simulasi · bukan GPS' : storedPosition ? 'Koordinat tersimpan · bukan live' : freshGps ? 'GPS diperbarui baru saja' : ageSeconds !== null ? 'Pembaruan GPS terlambat' : 'Data GPS masuk · waktu tidak tersedia';
            setLive(data.simulated ? 'demo' : storedPosition || !freshGps ? 'muted' : 'online', locationLabel);
            document.getElementById('location-detail').textContent = `${storedPosition ? 'Koordinat tercatat' : data.simulated ? 'Simulasi posisi' : 'Posisi terakhir'} ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            document.getElementById('updated-at').textContent = observedAt && !Number.isNaN(observedAt.valueOf())
                ? `Waktu data ${new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).format(observedAt)}`
                : storedPosition ? 'Waktu GPS tidak tercatat' : 'Waktu GPS tidak disertakan';
        } catch (error) { setLive('error', 'Koneksi lokasi terputus'); document.getElementById('location-detail').textContent = 'Tidak dapat mengambil pembaruan posisi.'; }
    }

    async function loadJourney() {
        const button = document.getElementById('refresh-button');
        button.disabled = true;
        try {
            const response = await fetch(routeUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Gagal memuat rute');
            const stations = await response.json();
            routeLayer?.clearLayers();
            document.getElementById('station-count').textContent = `${stations.length} stasiun`;
            if (!stations.length) {
                document.getElementById('route-subtitle').textContent = 'Informasi rute belum tersedia untuk nomor kereta ini.';
                document.getElementById('journey-summary').innerHTML = '<span class="summary-icon">!</span><span>Rute belum terdaftar</span>';
                document.getElementById('station-list').innerHTML = '<div class="empty-state">Pastikan nomor kereta benar atau hubungi pengelola data perjalanan.</div>';
                document.getElementById('map-caption').textContent = 'Rute belum tersedia';
                return;
            }
            const points = stations.map(s => [Number(s.latitude ?? s.Latitude), Number(s.longitude ?? s.Longitude)]).filter(p => Number.isFinite(p[0]) && Number.isFinite(p[1]));
            if (points.length && mapAvailable) {
                if (points.length > 1) L.polyline(points, { color: '#d44839', weight: 4, opacity: .86, dashArray: '2 8', lineCap: 'round' }).addTo(routeLayer);
                stations.forEach((station, index) => {
                    const lat = Number(station.latitude ?? station.Latitude), lng = Number(station.longitude ?? station.Longitude);
                    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
                    const name = station.stationName ?? station.StationName ?? station.name ?? 'Stasiun';
                    L.circleMarker([lat, lng], { radius: index === 0 || index === stations.length - 1 ? 7 : 5, color: '#d44839', weight: 2, fillColor: '#fff', fillOpacity: 1 }).bindPopup(`<b>${esc(name)}</b>`).addTo(routeLayer);
                });
                map.fitBounds(L.latLngBounds(points).pad(.18));
            }
            const first = stations[0].stationName ?? stations[0].StationName ?? 'Stasiun awal';
            const last = stations.at(-1).stationName ?? stations.at(-1).StationName ?? 'Stasiun akhir';
            document.getElementById('route-subtitle').textContent = `${first} → ${last}`;
            document.getElementById('map-caption').textContent = `${first} ke ${last}`;
            document.getElementById('journey-summary').innerHTML = `<span class="summary-icon">↗</span><span><b>${esc(first)}</b><small>Menuju ${esc(last)}</small></span>`;
            document.getElementById('station-list').innerHTML = stations.map((station, index) => {
                const name = station.stationName ?? station.StationName ?? station.name ?? 'Stasiun';
                const code = station.stationCode ?? station.StationCode ?? '';
                return `<div class="station-row"><span class="station-track ${index === 0 ? 'first' : ''} ${index === stations.length - 1 ? 'last' : ''}"><i></i></span><span class="station-copy"><b>${esc(name)}</b><small>${esc(code || (index === 0 ? 'Stasiun keberangkatan' : index === stations.length - 1 ? 'Stasiun tujuan' : 'Pemberhentian'))}</small></span>${index === 0 ? '<span class="station-tag">AWAL</span>' : index === stations.length - 1 ? '<span class="station-tag end-tag">AKHIR</span>' : ''}</div>`;
            }).join('');
        } catch (error) {
            document.getElementById('route-subtitle').textContent = 'Data rute tidak dapat dimuat saat ini.';
            document.getElementById('station-list').innerHTML = '<div class="empty-state">Periksa koneksi layanan dan coba perbarui kembali.</div>';
        } finally { button.disabled = false; }
    }
    document.getElementById('refresh-button').addEventListener('click', () => { loadJourney(); refreshLocation(); });
    loadJourney(); refreshLocation(); locationTimer = window.setInterval(refreshLocation, 15000);
    window.addEventListener('pagehide', () => { if (locationTimer) clearInterval(locationTimer); });
});
</script>
@endsection
