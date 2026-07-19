@extends('layouts.public')

@section('title', 'Global Port Dashboard')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css"/>
    <style>
        #port-map      { height: 520px; width: 100%; border-radius: 0.75rem; }
        #list-tbody tr { cursor: pointer; }
        #list-tbody tr:hover td { background: rgba(16,185,129,0.06); }
        .status-open      { color: #34d399; }
        .status-limited   { color: #fbbf24; }
        .status-congested { color: #fb923c; }
        .status-closed    { color: #f87171; }
    </style>
@endpush

@section('content')

{{-- ── Header ────────────────────────────────────────────────── --}}
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-white">Global Port Dashboard</h1>
        <p class="mt-1 text-sm text-slate-400">
            World Port Index — interactive map with search &amp; filter.
        </p>
    </div>
</div>

{{-- ── Stat cards ─────────────────────────────────────────────── --}}
<div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-5">
    <div class="rounded-xl border border-slate-700 bg-slate-800 px-5 py-4">
        <p class="text-2xl font-bold text-white" id="sc-total">{{ number_format($stats['total']) }}</p>
        <p class="mt-0.5 text-xs text-slate-400">Total Ports</p>
    </div>
    <div class="rounded-xl border border-emerald-800/50 bg-slate-800 px-5 py-4">
        <p class="text-2xl font-bold text-emerald-400" id="sc-open">{{ number_format($stats['open']) }}</p>
        <p class="mt-0.5 text-xs text-slate-400">Open</p>
    </div>
    <div class="rounded-xl border border-amber-800/50 bg-slate-800 px-5 py-4">
        <p class="text-2xl font-bold text-amber-400" id="sc-limited">{{ number_format($stats['limited']) }}</p>
        <p class="mt-0.5 text-xs text-slate-400">Limited</p>
    </div>
    <div class="rounded-xl border border-orange-800/50 bg-slate-800 px-5 py-4">
        <p class="text-2xl font-bold text-orange-400" id="sc-congested">{{ number_format($stats['congested']) }}</p>
        <p class="mt-0.5 text-xs text-slate-400">Congested</p>
    </div>
    <div class="rounded-xl border border-red-800/50 bg-slate-800 px-5 py-4">
        <p class="text-2xl font-bold text-red-400" id="sc-closed">{{ number_format($stats['closed']) }}</p>
        <p class="mt-0.5 text-xs text-slate-400">Closed</p>
    </div>
</div>

{{-- ── Search / filter bar ────────────────────────────────────── --}}
<div class="mb-4 flex flex-wrap items-end gap-3">
    <div class="flex-1 min-w-48">
        <label class="mb-1 block text-xs text-slate-500">Port name / code / city</label>
        <input id="f-name" type="text" placeholder="e.g. Singapore, SGSIN…"
               class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none">
    </div>
    <div class="w-44">
        <label class="mb-1 block text-xs text-slate-500">Country</label>
        <input id="f-country" type="text" placeholder="e.g. Germany…"
               class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none">
    </div>
    <div class="w-36">
        <label class="mb-1 block text-xs text-slate-500">Status</label>
        <select id="f-status"
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">
            <option value="">All statuses</option>
            <option value="Open">Open</option>
            <option value="Limited">Limited</option>
            <option value="Congested">Congested</option>
            <option value="Closed">Closed</option>
        </select>
    </div>
    <div class="flex gap-2 pb-0.5">
        <button id="btn-search"
                class="rounded-lg bg-emerald-700 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-600 transition-colors">
            Search
        </button>
        <button id="btn-reset"
                class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-400 hover:text-white transition-colors">
            Reset
        </button>
    </div>
    <span id="map-count" class="self-center text-xs text-slate-500 pb-0.5"></span>
</div>

{{-- ── Map ─────────────────────────────────────────────────────── --}}
<div class="mb-6 rounded-xl border border-slate-700 bg-slate-800 p-2 shadow-lg shadow-black/20 relative">
    <div id="port-map"></div>
    {{-- Loading overlay --}}
    <div id="map-loader"
         class="absolute inset-2 flex items-center justify-center rounded-xl bg-slate-900/80 text-slate-300 text-sm gap-3 z-[9999]">
        <svg class="h-5 w-5 animate-spin text-emerald-400" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
        </svg>
        Loading ports…
    </div>
</div>

{{-- ── Legend ──────────────────────────────────────────────────── --}}
<div class="mb-6 flex flex-wrap items-center gap-5 text-xs text-slate-400">
    <span class="flex items-center gap-1.5"><span class="inline-block h-3 w-3 rounded-full bg-emerald-500"></span> Open</span>
    <span class="flex items-center gap-1.5"><span class="inline-block h-3 w-3 rounded-full bg-amber-400"></span> Limited</span>
    <span class="flex items-center gap-1.5"><span class="inline-block h-3 w-3 rounded-full bg-orange-500"></span> Congested</span>
    <span class="flex items-center gap-1.5"><span class="inline-block h-3 w-3 rounded-full bg-red-500"></span> Closed</span>
</div>

{{-- ── Port list table ─────────────────────────────────────────── --}}
<div class="rounded-xl border border-slate-800 bg-slate-900 shadow-lg shadow-black/20">

    <div class="flex items-center justify-between border-b border-slate-800 px-5 py-3">
        <p class="text-sm font-semibold text-white">
            Port List
            <span id="list-total-label" class="ml-2 text-xs font-normal text-slate-500"></span>
        </p>
        <div class="flex items-center gap-3">
            <button id="btn-prev"
                    class="rounded-md border border-slate-700 px-3 py-1 text-xs text-slate-400 hover:text-white disabled:opacity-30 transition-colors"
                    disabled>← Prev</button>
            <span id="page-label" class="text-xs text-slate-500">Page 1</span>
            <button id="btn-next"
                    class="rounded-md border border-slate-700 px-3 py-1 text-xs text-slate-400 hover:text-white disabled:opacity-30 transition-colors">
                Next →
            </button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-800 bg-slate-950 text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Port</th>
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">City</th>
                    <th class="px-4 py-3">Country</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-right">Coordinates</th>
                </tr>
            </thead>
            <tbody id="list-tbody" class="divide-y divide-slate-800 text-slate-300">
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Loading…</td></tr>
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Leaflet setup ───────────────────────────────────────────
    var map = L.map('port-map', { preferCanvas: true }).setView([20, 0], 2);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
        subdomains: 'abcd', maxZoom: 19
    }).addTo(map);

    var clusterGroup = L.markerClusterGroup({
        chunkedLoading: true,
        chunkInterval: 100,
        chunkDelay: 50,
        maxClusterRadius: 60,
        showCoverageOnHover: false,
        iconCreateFunction: function (cluster) {
            var count = cluster.getChildCount();
            var size  = count > 1000 ? 'large' : count > 100 ? 'medium' : 'small';
            var colors = { small: '#10b981', medium: '#fbbf24', large: '#f87171' };
            return L.divIcon({
                html: '<div style="background:' + colors[size] + ';color:#0f172a;border-radius:50%;'
                    + 'width:36px;height:36px;display:flex;align-items:center;justify-content:center;'
                    + 'font-weight:700;font-size:11px;border:2px solid rgba(255,255,255,0.2)">'
                    + count + '</div>',
                className: '',
                iconSize: [36, 36],
                iconAnchor: [18, 18],
            });
        },
    });
    map.addLayer(clusterGroup);

    // Status → colour map
    var COLORS = {
        'Open':      '#10b981',
        'Limited':   '#fbbf24',
        'Congested': '#fb923c',
        'Closed':    '#ef4444',
    };

    // ── Build markers from GeoJSON features ────────────────────
    function renderMapFeatures(features) {
        clusterGroup.clearLayers();

        features.forEach(function (f) {
            var p   = f.properties;
            var lat = f.geometry.coordinates[1];
            var lng = f.geometry.coordinates[0];
            var col = COLORS[p.status] || '#94a3b8';

            var icon = L.divIcon({
                className: '',
                html: '<div style="width:9px;height:9px;border-radius:50%;background:'
                    + col + ';border:1.5px solid rgba(255,255,255,0.3)"></div>',
                iconSize: [9, 9],
                iconAnchor: [4, 4],
            });

            var popup = '<div style="font-size:13px;min-width:160px">'
                + '<strong>' + p.name + '</strong><br>'
                + '<span style="font-family:monospace;font-size:11px;color:#94a3b8">' + p.code + '</span>'
                + (p.city    ? '<br>📍 ' + p.city    : '')
                + (p.country ? '<br>🌍 ' + p.country : '')
                + '<br>Status: <span style="color:' + col + ';font-weight:600">' + p.status + '</span>'
                + (p.desc    ? '<br><small style="color:#94a3b8">' + p.desc + '</small>' : '')
                + '</div>';

            L.marker([lat, lng], { icon: icon })
             .bindPopup(popup)
             .addTo(clusterGroup);
        });

        document.getElementById('map-count').textContent =
            features.length.toLocaleString() + ' ports on map';
        document.getElementById('map-loader').style.display = 'none';
    }

    // ── Fetch map data from API ─────────────────────────────────
    function loadMap() {
        document.getElementById('map-loader').style.display = 'flex';

        var params = buildParams();
        params.limit = 6000;

        fetch('/api/ports/map?' + new URLSearchParams(params))
            .then(function (r) { return r.json(); })
            .then(function (json) { renderMapFeatures(json.features || []); })
            .catch(function () {
                document.getElementById('map-loader').style.display = 'none';
                document.getElementById('map-count').textContent = 'Failed to load map data';
            });
    }

    // ── Port list pagination ────────────────────────────────────
    var currentPage = 1;
    var lastMeta    = null;

    function loadList(page) {
        currentPage = page;

        var params = buildParams();
        params.page     = page;
        params.per_page = 50;

        fetch('/api/ports/list?' + new URLSearchParams(params))
            .then(function (r) { return r.json(); })
            .then(function (json) { renderList(json); })
            .catch(function () {
                document.getElementById('list-tbody').innerHTML =
                    '<tr><td colspan="6" class="px-4 py-6 text-center text-red-400">Failed to load ports.</td></tr>';
            });
    }

    function renderList(json) {
        lastMeta = json.meta;
        var tbody = document.getElementById('list-tbody');

        if (!json.data || json.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No ports found.</td></tr>';
            document.getElementById('list-total-label').textContent = '';
            document.getElementById('btn-prev').disabled = true;
            document.getElementById('btn-next').disabled = true;
            return;
        }

        var html = '';
        json.data.forEach(function (p) {
            var col     = COLORS[p.status] || '#94a3b8';
            var flagImg = p.flag ? '<img src="' + p.flag + '" class="inline-block h-4 w-5 mr-1 rounded-sm object-cover align-middle" alt="">' : '';
            var coords  = (p.lat !== null && p.lng !== null)
                ? p.lat.toFixed(4) + ', ' + p.lng.toFixed(4)
                : '—';

            html += '<tr data-lat="' + (p.lat || '') + '" data-lng="' + (p.lng || '') + '">'
                + '<td class="px-4 py-2.5 font-medium text-white">' + escHtml(p.name) + '</td>'
                + '<td class="px-4 py-2.5 font-mono text-xs text-emerald-400">' + escHtml(p.code) + '</td>'
                + '<td class="px-4 py-2.5 text-slate-400">' + (p.city ? escHtml(p.city) : '—') + '</td>'
                + '<td class="px-4 py-2.5">' + flagImg + escHtml(p.country) + '</td>'
                + '<td class="px-4 py-2.5 text-center">'
                +   '<span style="color:' + col + ';background:' + col + '22;padding:2px 8px;'
                +   'border-radius:9999px;font-size:11px;font-weight:600">' + p.status + '</span>'
                + '</td>'
                + '<td class="px-4 py-2.5 text-right font-mono text-xs text-slate-500">' + coords + '</td>'
                + '</tr>';
        });
        tbody.innerHTML = html;

        // Click row → fly to port on map
        tbody.querySelectorAll('tr[data-lat]').forEach(function (row) {
            row.addEventListener('click', function () {
                var lat = parseFloat(row.dataset.lat);
                var lng = parseFloat(row.dataset.lng);
                if (!isNaN(lat) && !isNaN(lng)) {
                    map.flyTo([lat, lng], 10, { duration: 1.2 });
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        });

        // Pagination controls
        var meta = json.meta;
        document.getElementById('list-total-label').textContent =
            meta.total.toLocaleString() + ' ports';
        document.getElementById('page-label').textContent =
            'Page ' + meta.current_page + ' / ' + meta.last_page;
        document.getElementById('btn-prev').disabled = meta.current_page <= 1;
        document.getElementById('btn-next').disabled = meta.current_page >= meta.last_page;
    }

    // ── Helpers ─────────────────────────────────────────────────
    function buildParams() {
        var params = {};
        var q       = document.getElementById('f-name').value.trim();
        var country = document.getElementById('f-country').value.trim();
        var status  = document.getElementById('f-status').value;
        if (q)       params.q       = q;
        if (country) params.country = country;
        if (status)  params.status  = status;
        return params;
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // ── Event wiring ────────────────────────────────────────────
    function doSearch() {
        currentPage = 1;
        loadMap();
        loadList(1);
    }

    document.getElementById('btn-search').addEventListener('click', doSearch);

    document.getElementById('btn-reset').addEventListener('click', function () {
        document.getElementById('f-name').value    = '';
        document.getElementById('f-country').value = '';
        document.getElementById('f-status').value  = '';
        doSearch();
    });

    ['f-name', 'f-country'].forEach(function (id) {
        document.getElementById(id).addEventListener('keydown', function (e) {
            if (e.key === 'Enter') doSearch();
        });
    });

    document.getElementById('f-status').addEventListener('change', doSearch);

    document.getElementById('btn-prev').addEventListener('click', function () {
        if (currentPage > 1) loadList(currentPage - 1);
    });

    document.getElementById('btn-next').addEventListener('click', function () {
        if (lastMeta && currentPage < lastMeta.last_page) loadList(currentPage + 1);
    });

    // ── Initial load ────────────────────────────────────────────
    loadMap();
    loadList(1);
});
</script>
@endpush
