@extends('layouts.user')

@section('title', 'Dashboard — Global Supply Chain Intelligence')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="{{ asset('css/public-dashboard.css') }}">
<style>
    #riskMap {
        height: 600px;
        width: 100%;
        border-radius: 12px;
        z-index: 1;
    }
    .legend {
        background: rgba(15, 23, 42, 0.95);
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #334155;
        color: #e2e8f0;
        font-size: 12px;
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 4px;
    }
    .legend-color {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.3);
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
    {{-- ── Hero ─────────────────────────────────────────────────── --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-800">
            Peta Risiko Rantai Pasok
            <span class="text-amber-600">Global</span>
        </h1>
        <p class="mt-2 text-slate-600">
            Visualisasi kondisi risiko rantai pasok global berdasarkan data real-time
        </p>
    </div>

    {{-- ── Stat cards (3 only) ───────────────────────────────────────────── --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach([
            ['Total Negara',  $stats['countries'], '🌍', 'border-amber-200'],
            ['Total Pelabuhan', $stats['ports'], '⚓', 'border-blue-200'],
            ['API Aktif', 7, '🔗', 'border-emerald-200'],
        ] as [$label, $value, $icon, $border])
            <div class="stat-card-glass {{ $border }} group">
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-2xl leading-none">{{ $icon }}</span>
                </div>
                <p class="text-3xl font-bold text-slate-800">{{ number_format($value) }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    {{-- ── Main content: Map + Top 10 List dengan layout lebih luas ────────────────────────────────────── --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-4">

        {{-- Map Panel (3/4 width untuk lebih luas) --}}
        <div class="xl:col-span-3">
            <div class="map-container-wrapper">
                <div class="border-b border-slate-200 px-5 py-4 bg-gradient-to-r from-amber-50 to-transparent">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="font-semibold text-slate-800">🗺️ Peta Risiko Global</h2>
                            <p class="text-xs text-slate-600 mt-1">Klik marker Top 10 negara untuk melihat detail</p>
                        </div>
                        <div class="text-xs text-slate-600">
                            <span class="font-medium">Legenda:</span>
                            <span class="ml-2">🟢 Rendah</span>
                            <span class="ml-2">🟡 Sedang</span>
                            <span class="ml-2">🔴 Tinggi</span>
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    <div id="riskMap"></div>
                </div>
            </div>
        </div>

        {{-- Top 10 Risk Countries (1/4 width) --}}
        <div class="xl:col-span-1">
            <div class="top10-container-wrapper">
                <div class="border-b border-slate-200 px-5 py-4 bg-gradient-to-r from-red-50 to-transparent">
                    <h2 class="font-semibold text-slate-800">🔴 10 Negara Risiko Tertinggi</h2>
                    <p class="text-xs text-slate-600 mt-1">Berdasarkan agregasi data real-time</p>
                </div>
                <div class="divide-y divide-slate-200 max-h-[600px] overflow-y-auto">
                    @forelse($topRisk as $index => $r)
                        <div class="flex items-center justify-between px-5 py-3 hover:bg-amber-50/50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="text-slate-500 font-bold text-sm w-6">{{ $index + 1 }}</span>
                                @if($r->country?->flag_url)
                                    <img src="{{ $r->country->flag_url }}" class="h-5 w-7 shrink-0 rounded-sm object-cover shadow-sm" alt="">
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-slate-800">{{ $r->country?->name ?? '—' }}</p>
                                    <p class="text-xs text-slate-500">{{ $r->country?->region ?? '' }}</p>
                                </div>
                            </div>
                            <div class="ml-4 shrink-0 text-right">
                                <p class="text-sm font-bold
                                    {{ $r->risk_level === 'Critical' ? 'text-red-600' :
                                      ($r->risk_level === 'High'     ? 'text-orange-600' :
                                      ($r->risk_level === 'Medium'   ? 'text-amber-600' : 'text-emerald-600')) }}">
                                    {{ number_format($r->total_score, 1) }}
                                </p>
                                <p class="text-xs text-slate-500">{{ $r->risk_level }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="px-5 py-6 text-sm text-slate-500">Tidak ada data risiko.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map
    const map = L.map('riskMap').setView([20, 0], 2);

    // Add tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18,
    }).addTo(map);

    // Top 10 country IDs (can interact)
    const top10CountryIds = @json($top10CountryIds);

    // All countries with risk scores
    const countriesData = @json($countriesData);

    // Add markers
    countriesData.forEach(country => {
        const isTop10 = top10CountryIds.includes(country.country_id);
        
        // Determine color based on risk level
        let color = '#10B981'; // green (low)
        if (country.risk_score >= 70) {
            color = '#EF4444'; // red (high/critical)
        } else if (country.risk_score >= 40) {
            color = '#F59E0B'; // yellow (medium)
        }

        // Create attractive custom marker instead of simple circle
        let markerSize = isTop10 ? 24 : 16;
        let borderSize = isTop10 ? 3 : 2;
        
        const marker = L.marker([country.lat, country.lng], {
            icon: L.divIcon({
                className: 'custom-risk-marker',
                html: `
                    <div style="
                        width: ${markerSize}px;
                        height: ${markerSize}px;
                        background: radial-gradient(circle, ${color}, ${color}cc);
                        border: ${borderSize}px solid white;
                        border-radius: 50%;
                        box-shadow: 0 3px 8px rgba(0,0,0,0.3), 0 0 0 ${isTop10 ? '3px' : '2px'} ${color}44;
                        cursor: pointer;
                        ${isTop10 ? 'animation: pulse-ring 2s ease-in-out infinite;' : ''}
                        position: relative;
                    " onmouseover="this.style.transform='scale(1.3)'" onmouseout="this.style.transform='scale(1)'">
                        ${isTop10 ? `<div style="
                            position: absolute;
                            top: -4px;
                            right: -4px;
                            width: 12px;
                            height: 12px;
                            background: #ff3333;
                            border: 1px solid white;
                            border-radius: 50%;
                            font-size: 8px;
                            color: white;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-weight: bold;
                        ">!</div>` : ''}
                    </div>
                    <style>
                        @keyframes pulse-ring {
                            0% {
                                box-shadow: 0 3px 8px rgba(0,0,0,0.3), 0 0 0 0 ${color}44;
                            }
                            50% {
                                box-shadow: 0 3px 8px rgba(0,0,0,0.3), 0 0 0 8px ${color}22;
                            }
                            100% {
                                box-shadow: 0 3px 8px rgba(0,0,0,0.3), 0 0 0 0 ${color}44;
                            }
                        }
                    </style>
                `,
                iconSize: [markerSize + 8, markerSize + 8],
                iconAnchor: [(markerSize + 8)/2, (markerSize + 8)/2]
            })
        }).addTo(map);

        // Handle click - User sudah login, semua negara bisa diklik
        marker.on('click', function() {
            // Show detailed popup untuk SEMUA negara (karena user sudah login)
            const popupContent = `
                <div style="min-width: 200px;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                        ${country.flag_url ? `<img src="${country.flag_url}" style="width: 24px; height: 16px; border-radius: 2px;">` : ''}
                        <strong style="font-size: 14px;">${country.name}</strong>
                        ${isTop10 ? '<span style="background: #ef4444; color: white; padding: 2px 6px; border-radius: 10px; font-size: 10px; font-weight: bold; margin-left: 4px;">TOP 10</span>' : ''}
                    </div>
                    <div style="margin-bottom: 4px;">
                        <strong>Risk Score:</strong> 
                        <span style="color: ${color}; font-weight: bold;">${country.risk_score.toFixed(1)}</span>
                    </div>
                    <div style="margin-bottom: 8px;">
                        <strong>Level:</strong> ${country.risk_level}
                    </div>
                    <a href="/user/countries/${country.iso2}" style="display: inline-block; margin-top: 4px; padding: 4px 12px; background: #f59e0b; color: white; text-decoration: none; border-radius: 4px; font-size: 12px;">
                        Lihat Detail Lengkap →
                    </a>
                </div>
            `;
            marker.bindPopup(popupContent).openPopup();
        });

        // Tooltip on hover
        if (isTop10) {
            marker.bindTooltip(`<strong>${country.name}</strong><br>Risk: ${country.risk_score.toFixed(1)}`, {
                direction: 'top',
                offset: [0, -5]
            });
        }
    });

    // Add legend
    const legend = L.control({ position: 'bottomright' });
    legend.onAdd = function() {
        const div = L.DomUtil.create('div', 'legend');
        div.innerHTML = `
            <div style="font-weight: 600; margin-bottom: 8px;">Tingkat Risiko</div>
            <div class="legend-item">
                <div class="legend-color" style="background: #10B981;"></div>
                <span>Rendah (0-39)</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: #F59E0B;"></div>
                <span>Sedang (40-69)</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: #EF4444;"></div>
                <span>Tinggi (70-100)</span>
            </div>
        `;
        return div;
    };
    legend.addTo(map);
});
</script>
@endpush
