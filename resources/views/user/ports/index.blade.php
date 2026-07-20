@extends('layouts.user')

@section('title', 'Global Port Dashboard')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css"/>
<link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/ports-enhanced.css') }}">

<style>
    /* Override widget-body untuk port map - REMOVE SCROLLBAR */
    .port-map-container .widget-body {
        padding: 0 !important;
        max-height: none !important;
        overflow: visible !important;
        overflow-y: visible !important;
        position: relative;
    }
    
    /* Responsive Port Map Heights */
    #port-map { 
        width: 100%; 
        border-radius: 12px; 
        z-index: 1;
        height: 800px;
    }
    
    @media (max-width: 1024px) {
        #port-map { height: 600px; }
    }
    
    @media (max-width: 768px) {
        #port-map { height: 450px; }
    }

    /* Marker cluster styling */
    .marker-cluster {
        background-color: rgba(245, 158, 11, 0.8);
        border: 2px solid white;
        border-radius: 50%;
        text-align: center;
        color: white;
        font-weight: bold;
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    
    .marker-cluster div {
        background-color: rgba(245, 158, 11, 0.9);
        border-radius: 50%;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .marker-cluster-small { width: 30px; height: 30px; }
    .marker-cluster-medium { width: 40px; height: 40px; }
    .marker-cluster-large { width: 50px; height: 50px; }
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
            Global <span class="text-amber-600">Port Dashboard</span>
        </h1>
        <p class="mt-2 text-slate-600">
            Interactive World Port Index with advanced search, filtering, and mapping capabilities.
        </p>
    </div>

    {{-- ── Enhanced Statistics Cards ───────────────────────────────────────────── --}}
    <div class="stats-enhanced">
        <div class="stat-card-enhanced">
            <div class="stat-icon-enhanced">⚓</div>
            <div class="stat-value-enhanced">{{ number_format($stats['total'] ?? 0) }}</div>
            <div class="stat-label-enhanced">Total Ports</div>
        </div>
        
        <div class="stat-card-enhanced">
            <div class="stat-icon-enhanced">🏢</div>
            <div class="stat-value-enhanced">{{ number_format($stats['major'] ?? 0) }}</div>
            <div class="stat-label-enhanced">Major Ports</div>
        </div>
        
        <div class="stat-card-enhanced">
            <div class="stat-icon-enhanced">🌍</div>
            <div class="stat-value-enhanced">{{ number_format($stats['countries'] ?? 0) }}</div>
            <div class="stat-label-enhanced">Countries</div>
        </div>
        
        <div class="stat-card-enhanced">
            <div class="stat-icon-enhanced">🟢</div>
            <div class="stat-value-enhanced">{{ number_format($stats['status']['open'] ?? 0) }}</div>
            <div class="stat-label-enhanced">Active Ports</div>
        </div>
        
        <div class="stat-card-enhanced">
            <div class="stat-icon-enhanced">🔴</div>
            <div class="stat-value-enhanced">{{ number_format($stats['risk']['high'] ?? 0) }}</div>
            <div class="stat-label-enhanced">High Risk</div>
        </div>
    </div>

    {{-- ── Search & Filter Section ─────────────────────────────────────── --}}
    <div class="search-section">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Search Port</label>
                <input id="port-search" type="text" placeholder="Port name, country, or code..."
                       class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 placeholder-slate-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Country</label>
                <select id="country-filter"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    <option value="">All Countries</option>
                    @foreach($countries ?? [] as $country)
                        <option value="{{ $country }}">{{ $country }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Port Size</label>
                <select id="size-filter"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    <option value="">All Sizes</option>
                    <option value="Large">Large Ports</option>
                    <option value="Medium">Medium Ports</option>
                    <option value="Small">Small Ports</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                <select id="status-filter"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    <option value="">All Status</option>
                    <option value="Open">Open</option>
                    <option value="Limited">Limited</option>
                    <option value="Congested">Congested</option>
                    <option value="Closed">Closed</option>
                </select>
            </div>
        </div>

        <div class="search-buttons">
            <button id="search-btn" class="search-btn search-btn-primary">
                🔍 Search
            </button>
            <button id="reset-btn" class="search-btn search-btn-secondary">
                ↺ Reset Filter
            </button>
        </div>
    </div>

    {{-- ── Results Info ─────────────────────────────────────────── --}}
    <div id="results-info" class="results-info" style="display: none;">
        📊 Loading results...
    </div>

    {{-- ── Main Content Grid ─────────────────────────────────────── --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-4">
        
        {{-- Port Map (3/4 width untuk lebih luas) --}}
        <div class="xl:col-span-3">
            <div class="widget-card port-map-container">
                <div class="widget-header">
                    <h3 class="widget-title">🗺️ Interactive Port Map</h3>
                    <button id="reset-view" class="widget-link">Reset View</button>
                </div>
                <div class="widget-body">
                    {{-- Map Filters --}}
                    <div class="map-filters">
                        <div class="map-filter-title">Quick Filters</div>
                        <div class="map-filter-item">
                            <input type="checkbox" class="map-filter-checkbox" value="open" checked>
                            <span>🟢 Active</span>
                        </div>
                        <div class="map-filter-item">
                            <input type="checkbox" class="map-filter-checkbox" value="large" checked>
                            <span>🏢 Large</span>
                        </div>
                        <div class="map-filter-item">
                            <input type="checkbox" class="map-filter-checkbox" value="medium" checked>
                            <span>🏭 Medium</span>
                        </div>
                        <div class="map-filter-item">
                            <input type="checkbox" class="map-filter-checkbox" value="small" checked>
                            <span>⚓ Small</span>
                        </div>
                        <div class="map-filter-item">
                            <input type="checkbox" class="map-filter-checkbox" value="high" checked>
                            <span>🔴 High Risk</span>
                        </div>
                    </div>

                    {{-- Map Legend --}}
                    <div class="map-legend">
                        <div class="legend-title">Port Status</div>
                        <div class="legend-item">
                            <div class="legend-marker" style="background: #10b981;"></div>
                            <span>Active Port</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-marker" style="background: #f59e0b;"></div>
                            <span>Limited</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-marker" style="background: #ea580c;"></div>
                            <span>Congested</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-marker" style="background: #ef4444;"></div>
                            <span>Closed</span>
                        </div>
                    </div>

                    <div id="port-map"></div>
                </div>
            </div>
        </div>

        {{-- Enhanced Port List (1/4 width) --}}
        <div class="xl:col-span-1">
            <div class="widget-card">
                <div class="widget-header">
                    <h3 class="widget-title">📋 Port List</h3>
                    <span class="text-xs text-slate-500" id="port-count">{{ $ports->count() ?? 0 }} ports</span>
                </div>
                <div class="widget-body max-h-[800px] overflow-y-auto">
                    <div id="port-list" class="space-y-3">
                        @foreach($ports ?? [] as $port)
                            <div class="port-card" 
                                 data-port-id="{{ $port->id }}"
                                 data-name="{{ strtolower($port->port_name ?? '') }}"
                                 data-country="{{ strtolower($port->country->name ?? '') }}"
                                 data-size="{{ $port->capacity ?? '' }}"
                                 data-status="{{ $port->status ?? '' }}"
                                 data-lat="{{ $port->latitude }}"
                                 data-lng="{{ $port->longitude }}"
                                 data-code="{{ $port->port_code ?? '' }}"
                                 data-capacity="{{ $port->capacity ?? 0 }}"
                                 data-congestion-level="{{ $port->congestion_level ?? 0 }}">
                                
                                <div class="port-header">
                                    <div class="port-icon">⚓</div>
                                    <div class="port-info">
                                        <h4>{{ $port->port_name }}</h4>
                                        <div class="port-country">
                                            @if($port->country?->flag_url)
                                                <img src="{{ $port->country->flag_url }}" alt="{{ $port->country->name }}">
                                            @endif
                                            <span>{{ $port->country->name ?? 'Unknown' }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="port-details">
                                    <div class="port-detail-item">
                                        <span class="port-detail-label">UNLOCODE</span>
                                        <span class="port-detail-value">{{ $port->port_code ?? 'N/A' }}</span>
                                    </div>
                                    <div class="port-detail-item">
                                        <span class="port-detail-label">Port Size</span>
                                        <span class="port-detail-value">
                                            @if($port->capacity >= 50000)
                                                Large
                                            @elseif($port->capacity >= 10000)
                                                Medium  
                                            @else
                                                Small
                                            @endif
                                        </span>
                                    </div>
                                    <div class="port-detail-item">
                                        <span class="port-detail-label">Status</span>
                                        <span class="status-badge status-{{ strtolower($port->status ?? 'open') }}">{{ $port->status ?? 'Open' }}</span>
                                    </div>
                                    <div class="port-detail-item">
                                        <span class="port-detail-label">Risk Score</span>
                                        <span class="risk-badge risk-{{ $port->congestion_level >= 70 ? 'high' : ($port->congestion_level >= 30 ? 'medium' : 'low') }}">
                                            @if($port->congestion_level >= 70)
                                                🔴 High
                                            @elseif($port->congestion_level >= 30)
                                                🟡 Medium
                                            @else
                                                🟢 Low
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="port-actions">
                                    <a href="{{ route('user.ports.show', $port->id) }}" class="port-btn port-btn-secondary" style="flex: 1;">
                                        ℹ️ View Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
<script src="{{ asset('js/ports-enhanced.js') }}"></script>

<script>
// Pass ports data to JavaScript - using collect to avoid potential errors
window.portsData = {!! collect($ports ?? [])->map(function($port) {
    return [
        'id' => $port->id,
        'name' => $port->port_name,
        'code' => $port->port_code,
        'country' => $port->country->name ?? 'Unknown',
        'lat' => (float) $port->latitude,
        'lng' => (float) $port->longitude,
        'status' => $port->status ?? 'Open',
        'capacity' => (int) $port->capacity,
        'congestion_level' => (int) $port->congestion_level,
        'flag_url' => $port->country->flag_url ?? null,
    ];
})->toJson() !!};

// Global function for "Show on Map" buttons
function showOnMap(portId) {
    if (window.portsManager) {
        window.portsManager.showOnMap(portId);
    }
}
</script>
@endpush