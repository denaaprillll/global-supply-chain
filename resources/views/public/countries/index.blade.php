@extends('layouts.public')

@section('title', 'Countries — Global Supply Chain Intelligence')

@section('content')

{{-- ── Header ────────────────────────────────────────────────── --}}
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-white">Countries</h1>
        <p class="mt-1 text-sm text-slate-400">
            {{ $countries->count() }} countries monitored — risk, weather, economy &amp; ports.
        </p>
    </div>
</div>

{{-- ── Filter bar ───────────────────────────────────────────── --}}
<div class="mb-5 flex flex-wrap items-end gap-3">
    <div class="flex-1 min-w-48">
        <label class="mb-1 block text-xs text-slate-500">Search country</label>
        <input id="f-search" type="text" placeholder="e.g. Germany, ID, Asia…"
               class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none">
    </div>
    <div class="w-44">
        <label class="mb-1 block text-xs text-slate-500">Region</label>
        <select id="f-region"
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">
            <option value="">All regions</option>
            @foreach($regions as $r)
                <option value="{{ $r }}">{{ $r }}</option>
            @endforeach
        </select>
    </div>
    <div class="w-36">
        <label class="mb-1 block text-xs text-slate-500">Risk level</label>
        <select id="f-risk"
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">
            <option value="">All levels</option>
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>
            <option value="Critical">Critical</option>
        </select>
    </div>
    <div class="w-36">
        <label class="mb-1 block text-xs text-slate-500">Sort by</label>
        <select id="f-sort"
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">
            <option value="name">Name A–Z</option>
            <option value="risk-desc">Highest Risk</option>
            <option value="risk-asc">Lowest Risk</option>
            <option value="ports-desc">Most Ports</option>
        </select>
    </div>
    <span id="count-label" class="self-center pb-0.5 text-xs text-slate-500"></span>
</div>

{{-- ── Country cards ────────────────────────────────────────── --}}
<div id="cards-grid" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    @foreach($countries as $country)
        @php
            $risk       = $country->latestRiskScore;
            $score      = $risk?->total_score;
            $level      = $risk?->risk_level ?? 'N/A';
            $weather    = $country->latestWeather;
            $portCount  = $country->ports_count ?? 0;

            $riskColor = match($level) {
                'Critical' => 'text-red-400',
                'High'     => 'text-orange-400',
                'Medium'   => 'text-amber-400',
                'Low'      => 'text-emerald-400',
                default    => 'text-slate-400',
            };
            $riskBorder = match($level) {
                'Critical' => 'hover:border-red-500/50',
                'High'     => 'hover:border-orange-500/50',
                'Medium'   => 'hover:border-amber-500/50',
                'Low'      => 'hover:border-emerald-500/50',
                default    => 'hover:border-slate-500/50',
            };
            $weatherIcon = $weather
                ? ($weather->storm_risk >= 75 ? '⛈' : ($weather->storm_risk >= 40 ? '🌧' : ($weather->weather_status === 'Snow' ? '❄️' : '🌤')))
                : '—';
        @endphp
        <a href="{{ route('public.countries.show', $country->iso2) }}"
           class="country-card flex flex-col rounded-xl border border-slate-700 bg-slate-800 p-5 shadow transition-colors {{ $riskBorder }}"
           data-name="{{ strtolower($country->name) }} {{ strtolower($country->iso2) }}"
           data-region="{{ $country->region }}"
           data-risk-level="{{ $level }}"
           data-risk-score="{{ $score ?? 0 }}"
           data-ports="{{ $portCount }}">

            {{-- Country header --}}
            <div class="mb-4 flex items-start justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    @if($country->flag_url)
                        <img src="{{ $country->flag_url }}" alt=""
                             class="h-6 w-8 shrink-0 rounded-sm object-cover shadow">
                    @endif
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-white">{{ $country->name }}</p>
                        <p class="text-xs text-slate-500">{{ $country->region ?? '—' }}</p>
                    </div>
                </div>
                <span class="shrink-0 rounded-md border border-slate-700 bg-slate-900 px-2 py-0.5 font-mono text-xs text-slate-400">
                    {{ $country->iso2 }}
                </span>
            </div>

            {{-- Stats row --}}
            <div class="flex-1 grid grid-cols-2 gap-x-4 gap-y-2.5 text-xs">
                {{-- Risk score --}}
                <div>
                    <p class="text-slate-500 mb-0.5">Risk Score</p>
                    <p class="font-bold {{ $riskColor }}">
                        {{ $score !== null ? number_format($score, 1) : 'N/A' }}
                        <span class="font-normal text-slate-500">/100</span>
                    </p>
                </div>
                {{-- Risk level --}}
                <div>
                    <p class="text-slate-500 mb-0.5">Risk Level</p>
                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold ring-1 ring-inset
                        {{ $level === 'Critical' ? 'bg-red-500/10 text-red-400 ring-red-500/20' :
                          ($level === 'High'     ? 'bg-orange-500/10 text-orange-400 ring-orange-500/20' :
                          ($level === 'Medium'   ? 'bg-amber-500/10 text-amber-400 ring-amber-500/20' :
                          ($level === 'Low'      ? 'bg-emerald-500/10 text-emerald-400 ring-emerald-500/20' :
                                                   'bg-slate-500/10 text-slate-400 ring-slate-500/20'))) }}">
                        {{ $level }}
                    </span>
                </div>
                {{-- Weather --}}
                <div>
                    <p class="text-slate-500 mb-0.5">Weather</p>
                    <p class="text-white">
                        {{ $weatherIcon }}
                        {{ $weather ? $weather->weather_status : 'No data' }}
                    </p>
                </div>
                {{-- Ports --}}
                <div>
                    <p class="text-slate-500 mb-0.5">Ports</p>
                    <p class="font-semibold {{ $portCount > 0 ? 'text-sky-400' : 'text-slate-500' }}">
                        {{ $portCount > 0 ? number_format($portCount) : 'None' }}
                    </p>
                </div>
            </div>

            {{-- Risk progress bar --}}
            @if($score !== null)
                <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-slate-700">
                    <div class="h-full rounded-full transition-all
                        {{ $level === 'Critical' ? 'bg-red-500' :
                          ($level === 'High'     ? 'bg-orange-500' :
                          ($level === 'Medium'   ? 'bg-amber-400' : 'bg-emerald-500')) }}"
                         style="width: {{ min(100, $score) }}%"></div>
                </div>
            @endif

            <div class="mt-3 text-right text-xs text-slate-600">
                View details →
            </div>
        </a>
    @endforeach
</div>

<div id="no-results" class="hidden mt-8 py-12 text-center text-slate-500">
    No countries match the selected filters.
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var cards  = Array.from(document.querySelectorAll('.country-card'));
    var grid   = document.getElementById('cards-grid');
    var noRes  = document.getElementById('no-results');

    function applyFilters() {
        var q      = document.getElementById('f-search').value.trim().toLowerCase();
        var region = document.getElementById('f-region').value;
        var risk   = document.getElementById('f-risk').value;
        var sort   = document.getElementById('f-sort').value;

        // Filter
        var visible = cards.filter(function (c) {
            var nameMatch   = q      === '' || c.dataset.name.includes(q);
            var regionMatch = region === '' || c.dataset.region === region;
            var riskMatch   = risk   === '' || c.dataset.riskLevel === risk;
            return nameMatch && regionMatch && riskMatch;
        });

        // Sort
        visible.sort(function (a, b) {
            if (sort === 'risk-desc') return parseFloat(b.dataset.riskScore) - parseFloat(a.dataset.riskScore);
            if (sort === 'risk-asc')  return parseFloat(a.dataset.riskScore) - parseFloat(b.dataset.riskScore);
            if (sort === 'ports-desc') return parseInt(b.dataset.ports) - parseInt(a.dataset.ports);
            // default: name A-Z (already sorted server-side, keep DOM order)
            return a.dataset.name.localeCompare(b.dataset.name);
        });

        // Hide all, re-append visible in sorted order
        cards.forEach(function (c) { c.style.display = 'none'; });
        visible.forEach(function (c) {
            c.style.display = '';
            grid.appendChild(c);
        });

        var count = visible.length;
        document.getElementById('count-label').textContent =
            count + ' countr' + (count === 1 ? 'y' : 'ies');
        noRes.classList.toggle('hidden', count > 0);
    }

    ['f-search', 'f-region', 'f-risk', 'f-sort'].forEach(function (id) {
        var el = document.getElementById(id);
        el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', applyFilters);
    });

    applyFilters(); // initial count label
});
</script>
@endpush
