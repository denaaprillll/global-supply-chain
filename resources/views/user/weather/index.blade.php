@extends('layouts.user')

@section('title', 'Global Weather Monitoring')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">
<style>
    /* ── Layout ──────────────────────────────────────────────── */
    .weather-dashboard-container {
        display: flex;
        position: relative;
        height: calc(100vh - 130px);
        min-height: 680px;
        width: 100%;
        overflow: hidden;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    #map-wrapper {
        flex: 1;
        height: 100%;
        position: relative;
        min-width: 0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #weather-map { 
        height: 100%; 
        width: 100%; 
        z-index: 1;
    }

    /* ── Side Panel ──────────────────────────────────────────── */
    #side-panel {
        position: absolute;
        right: 0; top: 0;
        height: 100%;
        width: 0;
        overflow: hidden;
        background: #fff;
        z-index: 1000;
        transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        border-left: 1px solid #e2e8f0;
        box-shadow: -6px 0 20px rgba(0,0,0,0.06);
    }
    #side-panel.open { width: 400px; }

    /* ── Mobile: Bottom Sheet ────────────────────────────────── */
    @media (max-width: 1023px) {
        #side-panel {
            position: absolute;
            top: auto; bottom: 0;
            right: auto; left: 0;
            width: 100% !important;
            max-width: 100%;
            height: 0;
            transition: height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: none;
            border-top: 1px solid #e2e8f0;
            border-radius: 24px 24px 0 0;
        }
        #side-panel.open { height: 68%; width: 100% !important; }
    }

    /* ── Panel Scrollbar ─────────────────────────────────────── */
    #panel-content::-webkit-scrollbar { width: 5px; }
    #panel-content::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

    /* ── Map Overlays ────────────────────────────────────────── */
    .map-overlay-top {
        position: absolute;
        top: 16px; left: 50%;
        transform: translateX(-50%);
        z-index: 900;
        width: 92%; max-width: 480px;
    }

    /* Leaflet Tooltip override */
    .leaflet-tooltip.wt-tooltip {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        padding: 8px 12px;
        font-size: 12px;
        color: #1e293b;
        font-weight: 600;
        white-space: nowrap;
    }
    .leaflet-tooltip.wt-tooltip::before { border-top-color: #e2e8f0 !important; }

    /* Leaflet Popup override */
    .leaflet-popup-content-wrapper {
        border-radius: 12px !important;
        box-shadow: 0 8px 24px rgba(0,0,0,0.14) !important;
        border: 1px solid #e2e8f0;
        padding: 0 !important;
        overflow: hidden;
    }
    .leaflet-popup-content { margin: 0 !important; }
    .leaflet-popup-tip { background: #fff !important; }
    .leaflet-popup-close-button { 
        right: 10px !important; top: 10px !important;
        color: #64748b !important; font-size: 18px !important;
        font-weight: 700 !important; z-index: 10;
    }

    /* ── Custom SVG Markers ──────────────────────────────────── */
    .wm-icon {
        display: flex; align-items: center; justify-content: center;
        border-radius: 50%;
        border: 2.5px solid rgba(255,255,255,0.9);
        box-shadow: 0 2px 8px rgba(0,0,0,0.25);
        font-size: 14px;
        line-height: 1;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        width: 28px; height: 28px;
    }
    .wm-icon:hover { transform: scale(1.25); box-shadow: 0 4px 14px rgba(0,0,0,0.35); }
    .wm-icon.active { 
        transform: scale(1.4); 
        box-shadow: 0 0 0 4px rgba(255,255,255,0.8), 0 4px 16px rgba(0,0,0,0.4);
        border-width: 3px;
    }
    .wm-icon.no-data { width: 18px; height: 18px; font-size: 10px; opacity: 0.6; }

    /* ── Legend Overlay ──────────────────────────────────────── */
    #legend-box {
        position: absolute;
        bottom: 40px; left: 14px;
        z-index: 900;
        background: rgba(255,255,255,0.96);
        backdrop-filter: blur(8px);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        min-width: 175px;
    }
    #legend-box h4 {
        font-size: 10px; font-weight: 800; color: #334155;
        text-transform: uppercase; letter-spacing: 0.08em;
        margin-bottom: 8px;
    }
    .legend-item {
        display: flex; align-items: center; gap: 8px;
        font-size: 12px; color: #475569; font-weight: 500;
        margin-bottom: 5px;
    }
    .legend-dot {
        width: 20px; height: 20px; border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.9);
        box-shadow: 0 1px 4px rgba(0,0,0,0.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; flex-shrink: 0;
    }

    /* ── Panel Detail Rows ───────────────────────────────────── */
    .detail-grid {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 8px; margin-bottom: 16px;
    }
    .detail-cell {
        background: #f8fafc; border: 1px solid #e2e8f0;
        border-radius: 10px; padding: 10px 12px;
    }
    .detail-cell .label { font-size: 10px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; }
    .detail-cell .value { font-size: 15px; font-weight: 700; color: #1e293b; margin-top: 2px; }
    .detail-cell .value.na { color: #cbd5e1; font-size: 13px; }

    .impact-badge {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 12px 14px; border-radius: 10px;
        border: 1px solid; margin-bottom: 16px;
    }
    .impact-badge .emoji { font-size: 20px; flex-shrink: 0; }
    .impact-badge .text { font-size: 12px; line-height: 1.5; color: #374151; }
    .impact-badge .text strong { display: block; font-size: 13px; margin-bottom: 2px; }

    .impact-low    { background: #f0fdf4; border-color: #86efac; }
    .impact-medium { background: #fffbeb; border-color: #fcd34d; }
    .impact-high   { background: #fff1f2; border-color: #fca5a5; }
</style>
@endpush

@section('content')
@php
    // Build enriched data map for the side panel (no extra AJAX needed)
    $richData = [];
    foreach ($weatherRecords as $rec) {
        $c = $rec->country;
        if (!$c) continue;
        $code = $rec->weather_code ?? 0;

        // Determine weather category from weather_code (Open-Meteo WMO standard)
        if ($code === 0)                        $cat = 'clear';
        elseif (in_array($code, [1, 2]))        $cat = 'partly_cloudy';
        elseif ($code === 3)                    $cat = 'overcast';
        elseif (in_array($code, [45, 48]))      $cat = 'fog';
        elseif (in_array($code, [51,53,55,56,57])) $cat = 'drizzle';
        elseif (in_array($code, [61,63,65]))    $cat = 'rain';
        elseif (in_array($code, [66,67]))       $cat = 'freezing_rain';
        elseif (in_array($code, [71,73,75,77])) $cat = 'snow';
        elseif (in_array($code, [80,81,82]))    $cat = 'rain_showers';
        elseif (in_array($code, [85,86]))       $cat = 'snow_showers';
        elseif (in_array($code, [95]))          $cat = 'thunderstorm';
        elseif (in_array($code, [96,99]))       $cat = 'severe_thunderstorm';
        elseif ($rec->wind_speed !== null && $rec->wind_speed > 60) $cat = 'strong_wind';
        elseif ($rec->storm_risk >= 50)         $cat = 'thunderstorm';
        elseif ($rec->storm_risk >= 20)         $cat = 'rain';
        else                                    $cat = 'clear';

        $richData[$c->name] = [
            'country_id'  => $c->id,
            'iso2'        => $c->iso2,
            'capital'     => $c->capital ?? 'N/A',
            'timezone'    => $rec->timezone ?? $c->timezone ?? 'N/A',
            'flag'        => $c->flag_url,
            'status'      => $rec->weather_status ?? 'N/A',
            'weather_code'=> $code,
            'category'    => $cat,
            'temp'        => $rec->temperature,
            'humidity'    => $rec->humidity,
            'pressure'    => $rec->pressure,
            'wind_speed'  => $rec->wind_speed,
            'rainfall'    => $rec->rainfall,
            'storm_risk'  => $rec->storm_risk,
            'updated'     => $rec->recorded_at ? $rec->recorded_at->diffForHumans() : 'N/A',
        ];
    }

    // Extend mapData with weather category (passed from controller via $mapData)
    // We'll build a lookup keyed by name for fast JS access
@endphp

{{-- ── Page Header ──────────────────────────────────────────────── --}}
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-slate-800">
            Global Weather <span class="text-amber-500">Monitoring</span>
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Interactive map · <span class="font-semibold text-slate-700">{{ $coveredCount }}</span> / {{ $totalCountries }} countries with data ·
            Last sync: <span id="last-synced" class="font-medium text-slate-600">{{ $lastSynced ? $lastSynced->diffForHumans() : 'never' }}</span>
        </p>
    </div>
    <button id="refresh-btn" class="inline-flex items-center gap-2 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 px-4 py-2.5 text-sm font-semibold text-amber-800 transition-all shadow-sm disabled:opacity-50">
        <span id="refresh-icon" class="text-base">🔄</span> Sync Weather Data
    </button>
</div>

{{-- ── Main Dashboard Container ─────────────────────────────────── --}}
<div class="weather-dashboard-container">

    {{-- Map Area --}}
    <div id="map-wrapper">

        {{-- Search Overlay --}}
        <div class="map-overlay-top relative">
            <div class="relative">
                <input id="map-search" type="text" placeholder="🔍  Search country..." autocomplete="off"
                       class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-3 pl-11 text-sm font-medium text-slate-800 shadow-lg focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 transition-all placeholder-slate-400">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M16.65 16.65A7.5 7.5 0 1 0 3 10.5a7.5 7.5 0 0 0 13.65 6.15z"/>
                </svg>
            </div>
            <div id="search-results"
                 class="absolute top-full left-0 mt-2 w-full bg-white rounded-xl shadow-xl border border-slate-100 overflow-hidden hidden max-h-64 overflow-y-auto z-[1000]">
            </div>
        </div>

        {{-- Map --}}
        <div id="weather-map"></div>

        {{-- Legend --}}
        <div id="legend-box">
            <h4>Weather Conditions</h4>
            <div class="legend-item"><div class="legend-dot" style="background:#fbbf24">☀</div> Clear Sky</div>
            <div class="legend-item"><div class="legend-dot" style="background:#7dd3fc">⛅</div> Partly Cloudy</div>
            <div class="legend-item"><div class="legend-dot" style="background:#94a3b8">☁</div> Overcast / Fog</div>
            <div class="legend-item"><div class="legend-dot" style="background:#3b82f6">🌧</div> Rain / Drizzle</div>
            <div class="legend-item"><div class="legend-dot" style="background:#1d4ed8">⛈</div> Thunderstorm</div>
            <div class="legend-item"><div class="legend-dot" style="background:#a78bfa">💨</div> Strong Wind</div>
            <div class="legend-item"><div class="legend-dot" style="background:#e0f2fe">❄</div> Snow</div>
            <div class="legend-item"><div class="legend-dot" style="background:#cbd5e1">❔</div> No Data</div>
        </div>
    </div>

    {{-- ── Side Panel ──────────────────────────────────────────── --}}
    <div id="side-panel">
        {{-- Close button --}}
        <button id="close-panel"
                class="absolute top-4 right-4 z-20 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center font-bold text-lg transition shadow-sm">
            ✕
        </button>

        {{-- Empty state --}}
        <div id="panel-empty" class="flex flex-col items-center justify-center flex-1 p-8 text-center min-w-[300px]">
            <span class="text-6xl mb-4">🌍</span>
            <p class="font-bold text-slate-700 text-xl">Select a Country</p>
            <p class="text-sm mt-2 text-slate-500 leading-relaxed max-w-[220px]">
                Click any marker on the map to view real-time weather details.
            </p>
        </div>

        {{-- Detail content --}}
        <div id="panel-content" class="hidden overflow-y-auto flex-1 p-5 min-w-[300px] w-full">

            {{-- Header --}}
            <div class="flex items-start gap-4 mb-5 pr-8">
                <img id="sp-flag" src="" alt="Flag"
                     class="w-[60px] h-[42px] object-cover rounded-lg shadow border border-slate-200 flex-shrink-0">
                <div>
                    <h2 id="sp-country-name" class="text-xl font-extrabold text-slate-800 leading-tight"></h2>
                    <p class="text-xs text-slate-500 mt-1">
                        <span id="sp-capital" class="font-semibold text-slate-600"></span> · <span id="sp-timezone"></span>
                    </p>
                    <p class="text-xs text-slate-400 mt-0.5">Synced: <span id="sp-updated"></span></p>
                </div>
            </div>

            {{-- Weather Banner --}}
            <div id="sp-banner" class="rounded-xl p-4 mb-5 flex items-center justify-between shadow-sm">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider opacity-70 mb-1">Current Condition</p>
                    <p id="sp-status" class="text-2xl font-extrabold leading-tight"></p>
                    <p class="text-sm font-medium opacity-70 mt-0.5">WMO Code: <span id="sp-code"></span></p>
                </div>
                <div id="sp-icon" class="text-6xl drop-shadow"></div>
            </div>

            {{-- Conditions Grid --}}
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 mt-1 flex items-center gap-1.5">
                <span class="w-1 h-3 bg-amber-400 rounded-full inline-block"></span> Conditions
            </p>
            <div class="detail-grid">
                <div class="detail-cell">
                    <div class="label">🌡 Temperature</div>
                    <div class="value" id="sp-temp">--</div>
                </div>
                <div class="detail-cell">
                    <div class="label">💧 Humidity</div>
                    <div class="value" id="sp-humidity">--</div>
                </div>
                <div class="detail-cell">
                    <div class="label">🌬 Wind Speed</div>
                    <div class="value" id="sp-wind">--</div>
                </div>
                <div class="detail-cell">
                    <div class="label">⬇ Pressure</div>
                    <div class="value" id="sp-pressure">--</div>
                </div>
                <div class="detail-cell">
                    <div class="label">🌧 Rainfall</div>
                    <div class="value" id="sp-rain">--</div>
                </div>
                <div class="detail-cell">
                    <div class="label">⚡ Storm Risk</div>
                    <div class="value" id="sp-risk-val">--</div>
                </div>
            </div>

            {{-- Risk Bar --}}
            <div class="mb-5">
                <div class="flex justify-between text-xs font-semibold text-slate-500 mb-1">
                    <span id="sp-risk-label">Storm Probability</span>
                    <span id="sp-risk-pct">0%</span>
                </div>
                <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden border border-slate-200">
                    <div id="sp-risk-bar" class="h-full rounded-full transition-all duration-700" style="width:0%"></div>
                </div>
            </div>

            {{-- Weather Impact on Supply Chain --}}
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-1.5">
                <span class="w-1 h-3 bg-red-400 rounded-full inline-block"></span> Weather Impact on Logistics
            </p>
            <div id="sp-impact" class="impact-badge impact-low mb-5">
                <span class="emoji">🟢</span>
                <span class="text">
                    <strong id="sp-impact-title">Low Impact</strong>
                    <span id="sp-impact-desc">Normal weather conditions, no disruptions expected.</span>
                </span>
            </div>


            {{-- Action Buttons --}}
            <div class="flex flex-col gap-2 pb-4">
                <a id="btn-country" href="#"
                   class="w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition shadow-sm hover:shadow-md text-sm">
                    🌍 View Country Detail
                </a>
                <div class="flex gap-2">
                    <a id="btn-economy" href="#"
                       class="flex-1 text-center bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 font-medium py-2.5 rounded-xl transition text-xs">
                        📊 Economy
                    </a>
                    <a id="btn-risk" href="#"
                       class="flex-1 text-center bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 font-medium py-2.5 rounded-xl transition text-xs">
                        ⚠️ Risk Score
                    </a>
                </div>
            </div>
        </div>
    </div>{{-- /side-panel --}}

</div>{{-- /dashboard container --}}

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ─── Weather Category Config ───────────────────────────────── */
    var WX = {
        clear:             { emoji:'☀️',  bg:'#fef9c3', color:'#b45309', markerBg:'#fbbf24', border:'#d97706' },
        partly_cloudy:     { emoji:'⛅',  bg:'#e0f2fe', color:'#0369a1', markerBg:'#7dd3fc', border:'#38bdf8' },
        overcast:          { emoji:'☁️',  bg:'#f1f5f9', color:'#475569', markerBg:'#94a3b8', border:'#64748b' },
        fog:               { emoji:'🌫️', bg:'#f1f5f9', color:'#475569', markerBg:'#94a3b8', border:'#64748b' },
        drizzle:           { emoji:'🌦️', bg:'#dbeafe', color:'#1d4ed8', markerBg:'#60a5fa', border:'#3b82f6' },
        rain:              { emoji:'🌧️', bg:'#dbeafe', color:'#1d4ed8', markerBg:'#3b82f6', border:'#2563eb' },
        rain_showers:      { emoji:'🌧️', bg:'#dbeafe', color:'#1d4ed8', markerBg:'#3b82f6', border:'#2563eb' },
        freezing_rain:     { emoji:'🌨️', bg:'#ede9fe', color:'#6d28d9', markerBg:'#a78bfa', border:'#7c3aed' },
        snow:              { emoji:'❄️',  bg:'#e0f2fe', color:'#0284c7', markerBg:'#bae6fd', border:'#7dd3fc' },
        snow_showers:      { emoji:'🌨️', bg:'#e0f2fe', color:'#0284c7', markerBg:'#bae6fd', border:'#7dd3fc' },
        thunderstorm:      { emoji:'⛈️', bg:'#fee2e2', color:'#b91c1c', markerBg:'#f87171', border:'#ef4444' },
        severe_thunderstorm:{ emoji:'⛈️',bg:'#fce7f3', color:'#9d174d', markerBg:'#f472b6', border:'#ec4899' },
        strong_wind:       { emoji:'💨',  bg:'#ede9fe', color:'#5b21b6', markerBg:'#a78bfa', border:'#7c3aed' },
        no_data:           { emoji:'❔',  bg:'#f8fafc', color:'#94a3b8', markerBg:'#cbd5e1', border:'#94a3b8' },
    };

    /* ─── Category from status/risk (fallback for mapData rows without weather_code) */
    function catFromRisk(d) {
        if (!d.has_data) return 'no_data';
        var s = (d.status || '').toLowerCase();
        if (s.includes('thunder') || s.includes('storm')) return 'thunderstorm';
        if (s.includes('snow'))    return 'snow';
        if (s.includes('fog') || s.includes('mist')) return 'fog';
        if (s.includes('rain') || s.includes('drizzle')) return 'rain';
        if (s.includes('cloud') || s.includes('overcast')) return 'overcast';
        if (s.includes('clear') || s.includes('sunny')) return 'clear';
        if (d.storm_risk >= 50) return 'thunderstorm';
        if (d.storm_risk >= 20) return 'rain';
        if (d.wind !== null && d.wind > 60) return 'strong_wind';
        return 'clear';
    }

    /* ─── Leaflet Map ─────────────────────────────────────────── */
    var map = L.map('weather-map', { zoomControl: false }).setView([20, 0], 2);
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    // Carto Positron – bright, clean, professional basemap
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
        subdomains: 'abcd', maxZoom: 19
    }).addTo(map);

    var mapData  = @json($mapData);
    var richData = @json($richData);
    var layerGroup = L.layerGroup().addTo(map);
    var markersMap  = {};   // key: country name (lowercase)
    var activeEl    = null; // currently active DOM div marker element
    var activeMarker = null;

    /* ─── Build Custom Div Marker ─────────────────────────────── */
    function makeIcon(cat, isLarge) {
        var wx   = WX[cat] || WX.no_data;
        var size = isLarge ? 36 : (cat === 'no_data' ? 18 : 28);
        return L.divIcon({
            className: '',
            html: `<div class="wm-icon${cat==='no_data'?' no-data':''}" 
                        style="width:${size}px;height:${size}px;background:${wx.markerBg};border-color:${wx.border};font-size:${Math.round(size*0.5)}px"
                        >${wx.emoji}</div>`,
            iconSize:   [size, size],
            iconAnchor: [size/2, size/2],
            popupAnchor:[0, -size/2]
        });
    }

    /* ─── Render Markers ──────────────────────────────────────── */
    function renderMap(data) {
        layerGroup.clearLayers();
        markersMap = {};

        data.forEach(function(d) {
            if (d.lat === null || d.lng === null) return;

            // Determine category
            var cat;
            if (richData[d.name]) {
                cat = richData[d.name].category;
            } else {
                cat = catFromRisk(d);
            }

            var marker = L.marker([d.lat, d.lng], {
                icon: makeIcon(cat, false),
                title: d.name
            }).addTo(layerGroup);

            // Tooltip
            marker.bindTooltip(
                `<b>${d.name}</b>${d.has_data ? '<br>' + (d.status || cat) : ''}`,
                { direction: 'top', className: 'wt-tooltip', offset: [0, -4] }
            );

            marker.on('click', function() { openPanel(d.name, marker); });

            marker._catDefault = cat;
            marker._countryName = d.name;
            markersMap[d.name.toLowerCase()] = marker;
        });
    }

    renderMap(mapData);

    /* ─── Panel Logic ─────────────────────────────────────────── */
    var sidePanel    = document.getElementById('side-panel');
    var closeBtn     = document.getElementById('close-panel');
    var panelEmpty   = document.getElementById('panel-empty');
    var panelContent = document.getElementById('panel-content');

    function resetActive() {
        if (activeEl) {
            activeEl.classList.remove('active');
            activeEl = null;
        }
        if (activeMarker) {
            activeMarker.setIcon(makeIcon(activeMarker._catDefault, false));
            activeMarker = null;
        }
    }

    function openPanel(countryName, markerObj) {
        var data = richData[countryName];
        resetActive();

        // Activate marker visually
        activeMarker = markerObj;
        activeMarker.setIcon(makeIcon(markerObj._catDefault, true));
        var el = activeMarker.getElement();
        if (el) {
            activeEl = el.querySelector('.wm-icon');
            if (activeEl) activeEl.classList.add('active');
        }

        // If no rich data, show minimal info from mapData
        var wx = WX[markerObj._catDefault] || WX.no_data;

        if (data) {
            var wxRich = WX[data.category] || WX.no_data;
            document.getElementById('sp-flag').src          = data.flag || '';
            document.getElementById('sp-country-name').textContent = countryName;
            document.getElementById('sp-capital').textContent    = data.capital;
            document.getElementById('sp-timezone').textContent   = data.timezone;
            document.getElementById('sp-updated').textContent    = data.updated;
            document.getElementById('sp-status').textContent     = data.status !== 'N/A' ? data.status : (wxRich.emoji + ' N/A');
            document.getElementById('sp-code').textContent       = data.weather_code ?? '--';
            document.getElementById('sp-icon').textContent       = wxRich.emoji;

            // Banner color
            var banner = document.getElementById('sp-banner');
            banner.style.background = wxRich.bg;
            banner.style.color      = wxRich.color;

            // Conditions
            document.getElementById('sp-temp').textContent     = data.temp     !== null ? parseFloat(data.temp).toFixed(1) + '°C'  : 'N/A';
            document.getElementById('sp-humidity').textContent = data.humidity !== null ? data.humidity + '%'                       : 'N/A';
            document.getElementById('sp-wind').textContent     = data.wind_speed !== null ? parseFloat(data.wind_speed).toFixed(1) + ' km/h' : 'N/A';
            document.getElementById('sp-pressure').textContent = data.pressure !== null ? data.pressure + ' hPa'                   : 'N/A';
            document.getElementById('sp-rain').textContent     = data.rainfall !== null ? parseFloat(data.rainfall).toFixed(1) + ' mm' : 'N/A';
            document.getElementById('sp-risk-val').textContent = data.storm_risk + '%';

            // Risk bar
            var risk = data.storm_risk;
            document.getElementById('sp-risk-pct').textContent = risk + '%';
            document.getElementById('sp-risk-bar').style.width = Math.min(risk, 100) + '%';

            var rBar = document.getElementById('sp-risk-bar');
            if (risk >= 50) {
                document.getElementById('sp-risk-label').textContent = 'Storm / High Risk';
                rBar.className = 'h-full rounded-full transition-all duration-700 bg-red-500';
            } else if (risk >= 20) {
                document.getElementById('sp-risk-label').textContent = 'Moderate Risk';
                rBar.className = 'h-full rounded-full transition-all duration-700 bg-amber-400';
            } else {
                document.getElementById('sp-risk-label').textContent = 'Low Risk';
                rBar.className = 'h-full rounded-full transition-all duration-700 bg-emerald-500';
            }

            // Weather Impact on Supply Chain
            var impactEl    = document.getElementById('sp-impact');
            var impactTitle = document.getElementById('sp-impact-title');
            var impactDesc  = document.getElementById('sp-impact-desc');
            var cat         = data.category;

            if (['thunderstorm','severe_thunderstorm'].includes(cat) || risk >= 60) {
                impactEl.className    = 'impact-badge impact-high mb-5';
                document.getElementById('sp-impact').querySelector('.emoji').textContent = '🔴';
                impactTitle.textContent = 'High Impact';
                impactDesc.textContent  = 'Severe storm or heavy rain. High risk of disrupting port operations, air freight, and ground transportation.';
            } else if (['rain','rain_showers','freezing_rain','strong_wind','drizzle'].includes(cat) || risk >= 20) {
                impactEl.className    = 'impact-badge impact-medium mb-5';
                document.getElementById('sp-impact').querySelector('.emoji').textContent = '🟡';
                impactTitle.textContent = 'Moderate Impact';
                impactDesc.textContent  = 'Moderate rain, drizzle, or strong wind conditions. Delivery delays and minor logistical disruptions possible.';
            } else {
                impactEl.className    = 'impact-badge impact-low mb-5';
                document.getElementById('sp-impact').querySelector('.emoji').textContent = '🟢';
                impactTitle.textContent = 'Low Impact';
                impactDesc.textContent  = 'Normal weather conditions. No significant disruption to supply chain operations expected.';
            }

            // Buttons
            document.getElementById('btn-country').href = '/user/countries/' + data.iso2;
            document.getElementById('btn-economy').href = '/user/countries/' + data.iso2 + '#economy';
            document.getElementById('btn-risk').href    = '/user/countries/' + data.iso2 + '#risk';

            panelEmpty.classList.add('hidden');
            panelContent.classList.remove('hidden');
        } else {
            // Country on map but no weather record
            document.getElementById('sp-flag').src = '';
            document.getElementById('sp-country-name').textContent = countryName;
            document.getElementById('sp-capital').textContent  = '—';
            document.getElementById('sp-timezone').textContent = '—';
            document.getElementById('sp-updated').textContent  = 'No data';
            document.getElementById('sp-status').textContent   = 'No weather data';
            document.getElementById('sp-code').textContent     = '--';
            document.getElementById('sp-icon').textContent     = '❔';
            document.getElementById('sp-banner').style.background = '#f8fafc';
            document.getElementById('sp-banner').style.color      = '#94a3b8';
            ['sp-temp','sp-humidity','sp-wind','sp-pressure','sp-rain','sp-risk-val'].forEach(id => {
                document.getElementById(id).textContent = 'N/A';
            });
            document.getElementById('sp-impact').className = 'impact-badge impact-low mb-5';
            document.getElementById('sp-impact').querySelector('.emoji').textContent = '🟢';
            document.getElementById('sp-impact-title').textContent = 'No Data';
            document.getElementById('sp-impact-desc').textContent  = 'No weather record found. Run a sync to fetch data for this country.';
            document.getElementById('btn-country').href = '#';
            document.getElementById('btn-economy').href = '#';
            document.getElementById('btn-risk').href    = '#';
            panelEmpty.classList.add('hidden');
            panelContent.classList.remove('hidden');
        }

        // Open panel & resize map
        sidePanel.classList.add('open');
        setTimeout(function() {
            map.invalidateSize();
            map.flyTo(markerObj.getLatLng(), 5, { duration: 0.7 });
        }, 50);
    }

    closeBtn.addEventListener('click', function() {
        sidePanel.classList.remove('open');
        resetActive();
        setTimeout(function() { map.invalidateSize(); }, 420);
    });

    /* ─── Search ──────────────────────────────────────────────── */
    var searchInput   = document.getElementById('map-search');
    var searchResults = document.getElementById('search-results');

    searchInput.addEventListener('input', function() {
        var q = this.value.trim().toLowerCase();
        searchResults.innerHTML = '';
        if (q.length < 1) { searchResults.classList.add('hidden'); return; }

        var matches = Object.keys(markersMap).filter(n => n.includes(q)).slice(0, 10);

        if (matches.length) {
            matches.forEach(function(m) {
                var btn = document.createElement('button');
                btn.className = 'w-full text-left px-5 py-3 text-sm text-slate-700 font-medium hover:bg-slate-50 border-b border-slate-100 last:border-0 transition-colors';
                var wx2 = WX[markersMap[m]._catDefault] || WX.no_data;
                btn.innerHTML = `<span class="mr-2">${wx2.emoji}</span>${markersMap[m]._countryName}`;
                btn.onclick = function() {
                    searchInput.value = '';
                    searchResults.classList.add('hidden');
                    openPanel(markersMap[m]._countryName, markersMap[m]);
                };
                searchResults.appendChild(btn);
            });
            searchResults.classList.remove('hidden');
        } else {
            var empty = document.createElement('div');
            empty.className = 'px-5 py-4 text-sm text-slate-400 text-center italic';
            empty.textContent = 'No country found';
            searchResults.appendChild(empty);
            searchResults.classList.remove('hidden');
        }
    });

    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });

    /* ─── Sync button ─────────────────────────────────────────── */
    var refreshBtn  = document.getElementById('refresh-btn');
    var refreshIcon = document.getElementById('refresh-icon');

    refreshBtn.addEventListener('click', function () {
        refreshIcon.textContent = '⏳';
        refreshBtn.disabled = true;

        fetch('/user/weather/sync', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(r => r.json())
        .then(function(json) {
            if (json.success) {
                refreshIcon.textContent = '✅';
                // Reload after a brief pause so the async job starts
                setTimeout(() => window.location.reload(), 3000);
            } else {
                refreshIcon.textContent = '❌';
                refreshBtn.disabled = false;
                setTimeout(() => { refreshIcon.textContent = '🔄'; }, 2000);
            }
        })
        .catch(function() {
            refreshIcon.textContent = '❌';
            refreshBtn.disabled = false;
            setTimeout(() => { refreshIcon.textContent = '🔄'; }, 2000);
        });
    });

});
</script>
@endpush
