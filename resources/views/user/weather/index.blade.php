@extends('layouts.user')

@section('title', 'Global Weather Monitoring')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">
<style>
    #weather-map { 
        height: 520px; 
        width: 100%; 
        border-radius: 12px; 
        z-index: 1;
    }
</style>
@endpush

@section('content')

{{-- Flower Decorations --}}
<div class="flower-decorations">
    <div class="flower-left">
        <img src="{{ asset('assets/bunga1.png') }}" alt="Decorative Flower">
    </div>
    <div class="flower-right">
        <img src="{{ asset('assets/bunga2.png') }}" alt="Decorative Flower">
    </div>
</div>

<div class="dashboard-content">
    {{-- ── Header ─────────────────────────────────────────────────── --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-800">
            Global Weather <span class="text-amber-600">Monitoring</span>
        </h1>
        <p class="mt-2 text-slate-600">
            {{ $coveredCount }} / {{ $totalCountries }} countries covered · 
            Last synced: <span id="last-synced">{{ $lastSynced ? $lastSynced->diffForHumans() : 'never' }}</span>
        </p>
    </div>

    {{-- ── Stat cards ───────────────────────────────────────────── --}}
    <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
        @foreach([
            ['Storm / High Risk', $stats['storm'], '⛈️', 'border-red-200', 'text-red-600'],
            ['Moderate Risk', $stats['moderate'], '🌧️', 'border-amber-200', 'text-amber-600'],
            ['Clear / Low Risk', $stats['clear'], '🌤️', 'border-emerald-200', 'text-emerald-600'],
            ['Countries with Data', $coveredCount, '🌍', 'border-blue-200', 'text-blue-600'],
        ] as [$label, $value, $icon, $border, $color])
            <div class="stat-card-glass {{ $border }} group">
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-2xl leading-none">{{ $icon }}</span>
                </div>
                <p class="text-3xl font-bold {{ $color }}" id="stat-{{ strtolower(explode(' ', $label)[0]) }}">{{ $value }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    {{-- ── Weather Map ────────────────────────────────────────────── --}}
    <div class="mb-6">
        <div class="map-container-wrapper">
            <div class="border-b border-slate-200 px-5 py-4 bg-gradient-to-r from-blue-50 to-transparent">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-semibold text-slate-800">🗺️ Global Weather Map</h2>
                        <p class="text-xs text-slate-600 mt-1">Real-time weather conditions worldwide</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div id="sync-progress" class="hidden text-xs text-blue-600">
                            <span id="sync-message">Syncing weather...</span>
                            <div class="w-32 bg-gray-200 rounded-full h-2 mt-1">
                                <div id="progress-bar" class="bg-blue-600 h-2 rounded-full transition-all duration-500" style="width: 0%"></div>
                            </div>
                            <span id="sync-counter" class="text-xs text-gray-500">0 / 0 countries</span>
                        </div>
                        <button id="refresh-btn"
                                class="inline-flex items-center gap-2 rounded-lg bg-amber-100 hover:bg-amber-200 border border-amber-300 px-4 py-2 text-sm font-medium text-amber-800 transition-colors disabled:opacity-50">
                            <span id="refresh-icon">🔄</span> <span id="refresh-text">Refresh</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div id="weather-map"></div>
            </div>
        </div>
    </div>

    {{-- ── Legend ────────────────────────────────────────────────── --}}
    <div class="mb-6 flex flex-wrap items-center gap-5 text-sm text-slate-600 justify-center">
        <span class="flex items-center gap-2">
            <span class="inline-block h-4 w-4 rounded-full bg-red-500 border-2 border-white shadow-sm"></span> 
            Storm / High Risk (&gt;50%)
        </span>
        <span class="flex items-center gap-2">
            <span class="inline-block h-4 w-4 rounded-full bg-amber-400 border-2 border-white shadow-sm"></span> 
            Moderate Risk (20–50%)
        </span>
        <span class="flex items-center gap-2">
            <span class="inline-block h-4 w-4 rounded-full bg-emerald-500 border-2 border-white shadow-sm"></span> 
            Clear (&lt;20%)
        </span>
        <span class="flex items-center gap-2">
            <span class="inline-block h-4 w-4 rounded-full bg-slate-400 border-2 border-white shadow-sm"></span> 
            No Data
        </span>
    </div>

    {{-- ── Search / Filter ───────────────────────────────────────── --}}
    <div class="mb-6 flex flex-wrap gap-3">
        <input id="card-search" type="text" placeholder="Search country…"
               class="flex-1 min-w-48 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 placeholder-slate-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
        <select id="card-filter"
                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
            <option value="">All conditions</option>
            <option value="storm">⛈ Storm / High Risk</option>
            <option value="moderate">🌧 Moderate Risk</option>
            <option value="clear">🌤 Clear</option>
        </select>
        <span id="card-count" class="self-center text-sm text-slate-500 font-medium"></span>
    </div>

    {{-- ── Country Cards Grid ────────────────────────────────────── --}}
    <div id="weather-cards"
         class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach($weatherRecords as $rec)
            @php
                $risk     = $rec->storm_risk;
                $riskClass = $risk >= 50
                    ? 'border-red-300 bg-red-50'
                    : ($risk >= 20 ? 'border-amber-300 bg-amber-50' : 'border-emerald-300 bg-emerald-50');
                $riskColor = $risk >= 50 ? 'text-red-600' : ($risk >= 20 ? 'text-amber-600' : 'text-emerald-600');
                $riskLabel = $risk >= 50 ? 'storm' : ($risk >= 20 ? 'moderate' : 'clear');
                $icon = $risk >= 50 ? '⛈️' : ($risk >= 20 ? '🌧️' : ($rec->weather_status === 'Snow' ? '❄️' : '🌤️'));
            @endphp
            <div class="weather-card {{ $riskClass }} rounded-xl border-2 px-4 py-4 shadow-sm transition-all hover:shadow-md hover:scale-[1.02]"
                 data-name="{{ strtolower($rec->country?->name ?? '') }}"
                 data-risk="{{ $riskLabel }}"
                 data-country-id="{{ $rec->country_id }}">

                <div class="mb-3 flex items-start justify-between">
                    <div class="flex items-center gap-2">
                        @if($rec->country?->flag_url)
                            <img src="{{ $rec->country->flag_url }}" class="h-5 w-7 rounded-sm object-cover shadow-sm" alt="">
                        @endif
                        <div>
                            <p class="font-semibold text-slate-800 text-sm leading-tight">
                                {{ $rec->country?->name ?? 'Unknown' }}
                            </p>
                            <p class="text-xs text-slate-500">{{ $rec->city }}</p>
                        </div>
                    </div>
                    <span class="text-2xl leading-none">{{ $icon }}</span>
                </div>

                <div class="mb-3 grid grid-cols-2 gap-x-3 gap-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Temp</span>
                        <span class="font-semibold text-slate-800">{{ number_format($rec->temperature, 1) }}°C</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Humidity</span>
                        <span class="font-semibold text-slate-800">{{ $rec->humidity }}%</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Wind</span>
                        <span class="font-semibold text-slate-800">{{ number_format($rec->wind_speed, 1) }} km/h</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Rain</span>
                        <span class="font-semibold text-slate-800">{{ number_format($rec->rainfall, 1) }} mm</span>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-slate-200 pt-3 mt-3">
                    <div>
                        <p class="text-sm font-medium text-slate-700">{{ $rec->weather_status }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold {{ $riskColor }} leading-none">{{ $risk }}%</p>
                        <p class="text-xs text-slate-500">storm risk</p>
                    </div>
                </div>

                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                    <div class="h-full rounded-full transition-all
                        {{ $risk >= 50 ? 'bg-red-500' : ($risk >= 20 ? 'bg-amber-400' : 'bg-emerald-500') }}"
                         style="width: {{ $risk }}%"></div>
                </div>

                <div class="mt-2 text-right text-xs text-slate-500">
                    {{ $rec->recorded_at?->diffForHumans() }}
                </div>
            </div>
        @endforeach
    </div>

    @if($weatherRecords->isEmpty())
        <div class="text-center py-16">
            <div class="mx-auto max-w-md">
                <div class="text-6xl mb-4">🌤️</div>
                <h3 class="text-lg font-semibold text-slate-800 mb-2">No Weather Data</h3>
                <p class="text-slate-600 text-sm">
                    Run <code class="bg-slate-100 text-slate-800 px-2 py-1 rounded text-xs">php artisan countries:sync --weather</code> 
                    to fetch weather data for all countries.
                </p>
            </div>
        </div>
    @endif

</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Leaflet map ────────────────────────────────────────────
    var map = L.map('weather-map').setView([20, 0], 2);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
        subdomains: 'abcd', maxZoom: 19
    }).addTo(map);

    var mapData = @json($mapData);
    var layerGroup = L.layerGroup().addTo(map);

    function renderMap(data) {
        layerGroup.clearLayers();
        data.forEach(function (d) {
            if (d.lat === null || d.lng === null) return;
            var color = d.storm_risk >= 50 ? '#ef4444'
                      : d.storm_risk >= 20 ? '#fbbf24'
                      : d.has_data         ? '#10b981'
                      :                      '#475569';

            L.circleMarker([d.lat, d.lng], {
                color: color, fillColor: color,
                fillOpacity: 0.65, radius: 7, weight: 1
            }).addTo(layerGroup).bindPopup(
                '<strong style="font-size:13px">' + d.name + '</strong><br>' +
                (d.has_data
                    ? 'Status: <b>' + d.status + '</b><br>' +
                      'Temp: '   + (d.temp  !== null ? d.temp.toFixed(1)  + ' °C'    : 'N/A') + '<br>' +
                      'Wind: '   + (d.wind  !== null ? d.wind.toFixed(1)  + ' km/h'  : 'N/A') + '<br>' +
                      'Rain: '   + (d.rain  !== null ? d.rain.toFixed(1)  + ' mm'    : 'N/A') + '<br>' +
                      'Storm risk: <b>' + d.storm_risk + '%</b><br>' +
                      '<small>' + d.updated + '</small>'
                    : '<i style="color:#94a3b8">No data</i>')
            );
        });
    }

    renderMap(mapData);

    // ── Card search / filter ────────────────────────────────────
    var cards = document.querySelectorAll('.weather-card');

    function filterCards() {
        var q      = document.getElementById('card-search').value.trim().toLowerCase();
        var risk   = document.getElementById('card-filter').value;
        var shown  = 0;
        cards.forEach(function (card) {
            var nameMatch = q === '' || card.dataset.name.includes(q);
            var riskMatch = risk === '' || card.dataset.risk === risk;
            var show      = nameMatch && riskMatch;
            card.style.display = show ? '' : 'none';
            if (show) shown++;
        });
        document.getElementById('card-count').textContent = shown + ' countries';
    }

    document.getElementById('card-search').addEventListener('input', filterCards);
    document.getElementById('card-filter').addEventListener('change', filterCards);
    filterCards();

    // ── Auto-refresh every 2 minutes (pulls fresh data from API) ─
    var refreshBtn  = document.getElementById('refresh-btn');
    var refreshIcon = document.getElementById('refresh-icon');
    var AUTO_REFRESH_MS = 2 * 60 * 1000; // 2 min polling

    function fetchFreshData() {
        refreshIcon.textContent = '⏳';
        refreshBtn.disabled = true;

        fetch('/user/weather/live')
            .then(function (r) { return r.json(); })
            .then(function (json) {
                if (!json.success) return;

                // Update stat cards
                document.getElementById('stat-storm').textContent    = json.stats.storm;
                document.getElementById('stat-moderate').textContent = json.stats.moderate;
                document.getElementById('stat-clear').textContent    = json.stats.clear;
                document.getElementById('stat-total').textContent    = json.stats.total;
                document.getElementById('last-synced').textContent   = json.last_synced;

                // Rebuild the Leaflet map with fresh coords
                renderMap(json.map_data);
            })
            .catch(function () { /* silent */ })
            .finally(function () {
                refreshIcon.textContent = '🔄';
                refreshBtn.disabled = false;
            });
    }

    refreshBtn.addEventListener('click', function () {
        refreshIcon.textContent = '⏳';
        refreshBtn.disabled = true;
        
        // Start manual sync
        fetch('/user/weather/sync', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(function(r) { return r.json(); })
        .then(function(json) {
            if (json.success) {
                // Show sync started message
                refreshIcon.textContent = '⏳';
                
                // Refresh the page after a delay to show updated data
                setTimeout(function() {
                    window.location.reload();
                }, 10000); // Wait 10 seconds for sync to process some countries
                
            } else {
                throw new Error(json.message || 'Sync failed');
            }
        })
        .catch(function(error) {
            console.error('Sync failed:', error);
            refreshIcon.textContent = '🔄';
            refreshBtn.disabled = false;
            // Fallback to regular refresh
            fetchFreshData();
            setTimeout(function () { window.location.reload(); }, 800);
        });
    });

    // Auto-refresh map every 2 min without full reload (just stats + map)
    setInterval(fetchFreshData, AUTO_REFRESH_MS);
});
</script>
@endpush
