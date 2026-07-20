@extends('layouts.user')

@section('title', $country->name . ' — Country Details')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">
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
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            @if($country->flag_url)
                <img src="{{ $country->flag_url }}" alt="{{ $country->name }} flag"
                     class="mb-3 h-10 rounded shadow">
            @endif
            <h1 class="text-3xl font-bold tracking-tight text-slate-800">
                {{ $country->name }}
                <span class="ml-2 text-lg font-normal text-slate-600">({{ $country->iso2 }})</span>
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                {{ $country->region }}{{ $country->subregion ? ' · ' . $country->subregion : '' }}
                @if($country->capital) · Capital: {{ $country->capital }}@endif
            </p>
        </div>
        <div class="flex items-center gap-3">
            @auth
                <form method="POST" action="{{ route('user.watchlist.toggle', $country->id) }}">
                    @csrf
                    @php $inWatchlist = auth()->user() ? \App\Models\Watchlist::where('user_id', auth()->id())->where('country_id', $country->id)->exists() : false; @endphp
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium transition-colors
                                   {{ $inWatchlist ? 'border-red-400 text-red-600 hover:bg-red-50' : 'border-emerald-400 text-emerald-600 hover:bg-emerald-50' }}">
                        {{ $inWatchlist ? '★ Remove from Watchlist' : '☆ Add to Watchlist' }}
                    </button>
                </form>
            @endauth
            <a href="{{ route('user.countries.index') }}"
               class="text-sm font-medium text-amber-600 hover:text-amber-700">
                ← Back to Countries
            </a>
        </div>
    </div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

    {{-- ── Economy & GDP ──────────────────────────────────── --}}
    <div class="widget-card">
        <div class="widget-header">
            <h3 class="widget-title">💼 Economy</h3>
        </div>
        <div class="widget-body">
            @php $economy = $country->latestEconomy; @endphp
            @if($economy)
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-slate-600">GDP (USD)</p>
                        <p class="font-semibold text-slate-800">
                            ${{ $economy->gdp ? number_format($economy->gdp / 1e9, 1) . 'B' : 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-slate-600">GDP per Capita</p>
                        <p class="font-semibold text-slate-800">
                            ${{ $economy->gdp_per_capita ? number_format($economy->gdp_per_capita) : 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-slate-600">Inflation</p>
                        <p class="font-semibold {{ ($economy->inflation ?? 0) > 5 ? 'text-red-600' : 'text-slate-800' }}">
                            {{ $economy->inflation !== null ? number_format($economy->inflation, 1) . '%' : 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-slate-600">Economic Growth</p>
                        <p class="font-semibold {{ ($economy->economic_growth ?? 0) < 0 ? 'text-red-600' : 'text-emerald-600' }}">
                            {{ $economy->economic_growth !== null ? number_format($economy->economic_growth, 1) . '%' : 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-slate-600">Unemployment</p>
                        <p class="font-semibold text-slate-800">
                            {{ $economy->unemployment !== null ? number_format($economy->unemployment, 1) . '%' : 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-slate-600">Year</p>
                        <p class="font-semibold text-slate-800">{{ $economy->year }}</p>
                    </div>
                </div>
            @else
                <p class="text-sm text-slate-500">No economy data available.</p>
            @endif
        </div>
    </div>

    {{-- ── Currency ──────────────────────────────────────── --}}
    <div class="widget-card">
        <div class="widget-header">
            <h3 class="widget-title">💱 Currency</h3>
        </div>
        <div class="widget-body">
            @php $currency = $country->currency; @endphp
            @if($currency)
                <div class="mb-4 flex items-center justify-between text-sm">
                    <div>
                        <p class="font-semibold text-slate-800 text-base">{{ $currency->name }}</p>
                        <p class="text-slate-600">{{ $currency->code }}
                            @if($currency->symbol) · {{ $currency->symbol }}@endif
                        </p>
                    </div>
                </div>
                @php
                    $latestRate = \App\Models\ExchangeRate::where('base_currency_id', $currency->id)
                        ->orderByDesc('recorded_at')
                        ->first();
                @endphp
                @if($latestRate)
                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-600">Rate vs USD</span>
                            <span class="font-semibold text-emerald-600">
                                {{ number_format($latestRate->exchange_rate, 4) }}
                            </span>
                        </div>
                        @if($latestRate->change_percentage !== null)
                            <div class="flex justify-between mt-1">
                                <span class="text-slate-600">Change</span>
                                <span class="font-medium {{ $latestRate->change_percentage >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $latestRate->change_percentage >= 0 ? '+' : '' }}{{ number_format($latestRate->change_percentage, 2) }}%
                                </span>
                            </div>
                        @endif
                        <p class="mt-2 text-xs text-slate-500">
                            As of {{ $latestRate->recorded_at->format('M d, Y') }}
                        </p>
                    </div>
                @else
                    <p class="text-sm text-slate-500">No exchange rate data available.</p>
                @endif
            @else
                <p class="text-sm text-slate-500">No currency data available.</p>
            @endif
        </div>
    </div>

    {{-- ── Current Weather ───────────────────────────────── --}}
    <div class="rounded-xl border border-slate-700 bg-slate-800 p-6 shadow-lg shadow-black/20">
        <h3 class="mb-4 border-b border-slate-700 pb-2 text-lg font-semibold text-white">Current Weather</h3>
        @php $weather = $country->latestWeather; @endphp
        @if($weather)
            <div class="mb-3 flex items-center gap-3">
                <span class="text-2xl">
                    {{ $weather->storm_risk >= 75 ? '⛈' : ($weather->storm_risk >= 40 ? '🌧' : '🌤') }}
                </span>
                <div>
                    <p class="font-semibold text-white">{{ $weather->weather_status }}</p>
                    <p class="text-xs text-slate-400">{{ $weather->city }}</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-slate-400">Temperature</p>
                    <p class="font-semibold text-white">{{ number_format($weather->temperature, 1) }} °C</p>
                </div>
                <div>
                    <p class="text-slate-400">Wind Speed</p>
                    <p class="font-semibold text-white">{{ number_format($weather->wind_speed, 1) }} km/h</p>
                </div>
                <div>
                    <p class="text-slate-400">Rainfall</p>
                    <p class="font-semibold text-white">{{ number_format($weather->rainfall, 1) }} mm</p>
                </div>
                <div>
                    <p class="text-slate-400">Humidity</p>
                    <p class="font-semibold text-white">{{ number_format($weather->humidity, 0) }}%</p>
                </div>
                <div>
                    <p class="text-slate-400">Storm Risk</p>
                    <p class="font-semibold {{ $weather->storm_risk >= 75 ? 'text-red-400' : ($weather->storm_risk >= 40 ? 'text-amber-400' : 'text-emerald-400') }}">
                        {{ $weather->storm_risk }}%
                    </p>
                </div>
                <div>
                    <p class="text-slate-400">Recorded</p>
                    <p class="font-semibold text-slate-300">{{ $weather->recorded_at?->diffForHumans() }}</p>
                </div>
            </div>
        @else
            <p class="text-sm text-slate-500">No weather data available.</p>
        @endif
    </div>

    {{-- ── Risk Score ─────────────────────────────────────── --}}
    <div class="rounded-xl border border-slate-700 bg-slate-800 p-6 shadow-lg shadow-black/20">
        <h3 class="mb-4 border-b border-slate-700 pb-2 text-lg font-semibold text-white">Risk Score</h3>
        @php $risk = $country->latestRiskScore; @endphp
        @if($risk)
            <div class="mb-5 flex items-center justify-between">
                <span class="text-5xl font-bold {{ $risk->total_score > 60 ? 'text-red-400' : ($risk->total_score > 30 ? 'text-amber-400' : 'text-emerald-400') }}">
                    {{ number_format($risk->total_score, 1) }}
                </span>
                <span class="inline-flex items-center rounded-full border px-3 py-1 text-sm font-semibold
                    {{ $risk->risk_level === 'Critical' ? 'border-red-500/30 bg-red-500/10 text-red-400' :
                      ($risk->risk_level === 'High'     ? 'border-orange-500/30 bg-orange-500/10 text-orange-400' :
                      ($risk->risk_level === 'Medium'   ? 'border-amber-500/30 bg-amber-500/10 text-amber-400' :
                                                          'border-emerald-500/30 bg-emerald-500/10 text-emerald-400')) }}">
                    {{ $risk->risk_level }} Risk
                </span>
            </div>
            <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-xs">
                @foreach([
                    ['Weather',      $risk->weather_score,      'bg-blue-400'],
                    ['Economy',      $risk->economy_score,      'bg-amber-400'],
                    ['Inflation',    $risk->inflation_score,    'bg-orange-400'],
                    ['Currency',     $risk->currency_score,     'bg-emerald-400'],
                    ['Political',    $risk->political_score,    'bg-purple-400'],
                    ['Port',         $risk->port_score,         'bg-sky-400'],
                ] as [$label, $val, $color])
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-slate-400">{{ $label }}</span>
                            <span class="text-slate-300">{{ $val !== null ? number_format($val, 1) : '—' }}</span>
                        </div>
                        <div class="h-1.5 w-full rounded-full bg-slate-700 overflow-hidden">
                            <div class="h-full rounded-full {{ $color }}"
                                 style="width: {{ min(100, $val ?? 0) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($risk->recommendation)
                <p class="mt-4 text-xs text-slate-400 leading-relaxed border-t border-slate-700 pt-3">
                    {{ $risk->recommendation }}
                </p>
            @endif
        @else
            <p class="text-sm text-slate-500">No risk score calculated yet.</p>
        @endif
    </div>

</div>

{{-- ── Population & Geography ───────────────────────────────── --}}
<div class="mt-6 rounded-xl border border-slate-700 bg-slate-800 p-6 shadow-lg shadow-black/20">
    <h3 class="mb-4 border-b border-slate-700 pb-2 text-lg font-semibold text-white">Overview</h3>
    <div class="grid grid-cols-2 gap-4 text-sm sm:grid-cols-4">
        <div>
            <p class="text-slate-400">Population</p>
            <p class="font-semibold text-white">{{ isset($country->latestEconomy->population) ? number_format($country->latestEconomy->population) : 'N/A' }}</p>
        </div>
        <div>
            <p class="text-slate-400">Area</p>
            <p class="font-semibold text-white">{{ $country->area ? number_format($country->area) . ' km²' : 'N/A' }}</p>
        </div>
        <div>
            <p class="text-slate-400">Capital</p>
            <p class="font-semibold text-white">{{ $country->capital ?? 'N/A' }}</p>
        </div>
        <div>
            <p class="text-slate-400">Timezone</p>
            <p class="font-semibold text-white">{{ $country->timezone ?? 'N/A' }}</p>
        </div>
    </div>
</div>

{{-- ── Ports ────────────────────────────────────────────────── --}}
@php $ports = $country->ports->sortBy('port_name'); @endphp
<div class="mt-6 rounded-xl border border-slate-700 bg-slate-800 shadow-lg shadow-black/20">
    <div class="flex items-center justify-between border-b border-slate-700 px-6 py-4">
        <h3 class="text-lg font-semibold text-white">
            ⚓ Ports
            <span class="ml-2 text-sm font-normal text-slate-400">({{ $ports->count() }})</span>
        </h3>
        @if($ports->count() > 0)
            <a href="{{ route('public.ports.index') }}?country={{ urlencode($country->name) }}"
               class="text-xs text-sky-400 hover:text-sky-300 transition-colors">
                View on map →
            </a>
        @endif
    </div>

    @if($ports->isEmpty())
        <div class="px-6 py-8 text-center text-sm text-slate-500">
            No ports recorded for this country.
        </div>
    @else
        {{-- Search within country ports --}}
        @if($ports->count() > 10)
            <div class="border-b border-slate-700 px-6 py-3">
                <input id="port-filter" type="text" placeholder="Filter ports…"
                       class="w-full rounded-lg border border-slate-700 bg-slate-900 px-3 py-1.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none">
            </div>
        @endif

        {{-- Stat mini-cards --}}
        <div class="grid grid-cols-2 gap-3 border-b border-slate-700 px-6 py-4 sm:grid-cols-4">
            @php
                $statusCounts = $ports->groupBy('status')->map->count();
            @endphp
            @foreach(['Open' => 'text-emerald-400', 'Limited' => 'text-amber-400', 'Congested' => 'text-orange-400', 'Closed' => 'text-red-400'] as $st => $cls)
                <div class="text-center">
                    <p class="text-lg font-bold {{ $cls }}">{{ $statusCounts[$st] ?? 0 }}</p>
                    <p class="text-xs text-slate-500">{{ $st }}</p>
                </div>
            @endforeach
        </div>

        {{-- Ports table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm" id="ports-table">
                <thead class="border-b border-slate-700 bg-slate-900 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Port Name</th>
                        <th class="px-6 py-3">Code</th>
                        <th class="px-6 py-3">City</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-right">Coordinates</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/60" id="ports-tbody">
                    @foreach($ports as $port)
                        <tr class="port-row hover:bg-slate-700/30 transition-colors"
                            data-name="{{ strtolower($port->port_name) }}">
                            <td class="px-6 py-3 font-medium text-white">{{ $port->port_name }}</td>
                            <td class="px-6 py-3 font-mono text-xs text-emerald-400">{{ $port->port_code }}</td>
                            <td class="px-6 py-3 text-slate-400">{{ $port->city ?: '—' }}</td>
                            <td class="px-6 py-3 text-center">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $port->status_color }}">
                                    {{ $port->status }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right font-mono text-xs text-slate-500">
                                @if($port->latitude !== null && $port->longitude !== null)
                                    <a href="https://www.openstreetmap.org/?mlat={{ $port->latitude }}&mlon={{ $port->longitude }}&zoom=12"
                                       target="_blank" rel="noopener noreferrer"
                                       class="text-sky-400 hover:text-sky-300 transition-colors"
                                       title="View on map">
                                        {{ number_format($port->latitude, 4) }}, {{ number_format($port->longitude, 4) }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var filterInput = document.getElementById('port-filter');
    if (!filterInput) return;
    filterInput.addEventListener('input', function () {
        var q = filterInput.value.trim().toLowerCase();
        document.querySelectorAll('.port-row').forEach(function (row) {
            row.style.display = (q === '' || row.dataset.name.includes(q)) ? '' : 'none';
        });
    });
});
</script>
@endpush
