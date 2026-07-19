@extends('layouts.public')

@section('title', 'Dashboard — Global Supply Chain Intelligence')

@section('content')

{{-- ── Hero ─────────────────────────────────────────────────── --}}
<div class="mb-8">
    <h1 class="text-3xl font-bold tracking-tight text-white">
        Global Supply Chain
        <span class="text-emerald-400">Intelligence</span>
    </h1>
    <p class="mt-2 text-slate-400">
        Real-time risk monitoring across {{ $stats['countries'] }} countries — weather, ports, economy &amp; news.
    </p>
</div>

{{-- ── Stat cards ───────────────────────────────────────────── --}}
<div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
    @foreach([
        ['Countries',  $stats['countries'], '🌍', 'public.countries.index', 'border-slate-700'],
        ['Ports',      $stats['ports'],     '⚓', 'public.ports.index',     'border-sky-800/50'],
        ['Weather',    $stats['weather'],   '🌤', 'public.weather.index',   'border-blue-800/50'],
        ['Risk Scored',$stats['risks'],     '📊', 'public.visualize.index', 'border-amber-800/50'],
        ['News',       $stats['news'],      '📰', 'public.news.index',      'border-purple-800/50'],
        ['Disasters',  $stats['disasters'], '⚠️', 'public.weather.index',   'border-red-800/50'],
    ] as [$label, $value, $icon, $route, $border])
        <a href="{{ route($route) }}"
           class="group flex flex-col rounded-xl border {{ $border }} bg-slate-800 px-4 py-4 transition hover:border-emerald-600/50 hover:bg-slate-700/50">
            <div class="mb-2 flex items-center justify-between">
                <span class="text-xl leading-none">{{ $icon }}</span>
                <svg class="h-3.5 w-3.5 text-slate-600 group-hover:text-emerald-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
            <p class="text-xl font-bold text-white">{{ number_format($value) }}</p>
            <p class="mt-0.5 text-xs text-slate-500">{{ $label }}</p>
        </a>
    @endforeach
</div>

{{-- ── Main content grid ────────────────────────────────────── --}}
<div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

    {{-- Top Risk Countries --}}
    <div class="rounded-xl border border-slate-700 bg-slate-800 shadow-lg shadow-black/20">
        <div class="flex items-center justify-between border-b border-slate-700 px-5 py-4">
            <h2 class="font-semibold text-white">🔴 Top Risk Countries</h2>
            <a href="{{ route('public.countries.index') }}" class="text-xs text-sky-400 hover:text-sky-300">View all →</a>
        </div>
        <div class="divide-y divide-slate-700/60">
            @forelse($topRisk as $r)
                <a href="{{ route('public.countries.show', $r->country?->iso2 ?? '') }}"
                   class="flex items-center justify-between px-5 py-3 hover:bg-slate-700/40 transition-colors">
                    <div class="flex items-center gap-3 min-w-0">
                        @if($r->country?->flag_url)
                            <img src="{{ $r->country->flag_url }}" class="h-5 w-7 shrink-0 rounded-sm object-cover" alt="">
                        @endif
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-white">{{ $r->country?->name ?? '—' }}</p>
                            <p class="text-xs text-slate-500">{{ $r->country?->region ?? '' }}</p>
                        </div>
                    </div>
                    <div class="ml-4 shrink-0 text-right">
                        <p class="text-sm font-bold
                            {{ $r->risk_level === 'Critical' ? 'text-red-400' :
                              ($r->risk_level === 'High'     ? 'text-orange-400' :
                              ($r->risk_level === 'Medium'   ? 'text-amber-400' : 'text-emerald-400')) }}">
                            {{ number_format($r->total_score, 1) }}
                        </p>
                        <p class="text-xs text-slate-500">{{ $r->risk_level }}</p>
                    </div>
                </a>
            @empty
                <p class="px-5 py-6 text-sm text-slate-500">No risk data yet.</p>
            @endforelse
        </div>
    </div>

    {{-- Weather Alerts --}}
    <div class="rounded-xl border border-slate-700 bg-slate-800 shadow-lg shadow-black/20">
        <div class="flex items-center justify-between border-b border-slate-700 px-5 py-4">
            <h2 class="font-semibold text-white">⛈ Storm Alerts</h2>
            <a href="{{ route('public.weather.index') }}" class="text-xs text-sky-400 hover:text-sky-300">View all →</a>
        </div>
        <div class="divide-y divide-slate-700/60">
            @forelse($weatherAlerts as $w)
                <a href="{{ route('public.countries.show', $w->country?->iso2 ?? '') }}"
                   class="flex items-center justify-between px-5 py-3 hover:bg-slate-700/40 transition-colors">
                    <div class="flex items-center gap-3 min-w-0">
                        @if($w->country?->flag_url)
                            <img src="{{ $w->country->flag_url }}" class="h-5 w-7 shrink-0 rounded-sm object-cover" alt="">
                        @endif
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-white">{{ $w->country?->name ?? '—' }}</p>
                            <p class="text-xs text-slate-500">{{ $w->weather_status }} · {{ $w->city }}</p>
                        </div>
                    </div>
                    <div class="ml-4 shrink-0 text-right">
                        <p class="text-sm font-bold text-red-400">{{ $w->storm_risk }}%</p>
                        <p class="text-xs text-slate-500">storm risk</p>
                    </div>
                </a>
            @empty
                <p class="px-5 py-6 text-sm text-slate-500">No storm alerts at this time.</p>
            @endforelse
        </div>
    </div>

    {{-- Recent Disasters --}}
    <div class="rounded-xl border border-slate-700 bg-slate-800 shadow-lg shadow-black/20">
        <div class="flex items-center justify-between border-b border-slate-700 px-5 py-4">
            <h2 class="font-semibold text-white">🌋 Recent Disasters</h2>
        </div>
        <div class="divide-y divide-slate-700/60">
            @forelse($recentDisasters as $d)
                <div class="flex items-start justify-between px-5 py-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-white">{{ $d->disaster_type ?? $d->type ?? 'Disaster' }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $d->country?->name ?? 'Unknown' }}
                            @if($d->occurred_at) · {{ \Carbon\Carbon::parse($d->occurred_at)->diffForHumans() }} @endif
                        </p>
                    </div>
                    @if(isset($d->severity) || isset($d->magnitude))
                        <span class="ml-3 shrink-0 text-xs font-semibold text-orange-400">
                            {{ $d->severity ?? $d->magnitude ?? '' }}
                        </span>
                    @endif
                </div>
            @empty
                <p class="px-5 py-6 text-sm text-slate-500">No recent disasters recorded.</p>
            @endforelse
        </div>
    </div>

    {{-- Latest News --}}
    <div class="rounded-xl border border-slate-700 bg-slate-800 shadow-lg shadow-black/20">
        <div class="flex items-center justify-between border-b border-slate-700 px-5 py-4">
            <h2 class="font-semibold text-white">📰 Latest News</h2>
            <a href="{{ route('public.news.index') }}" class="text-xs text-sky-400 hover:text-sky-300">View all →</a>
        </div>
        <div class="divide-y divide-slate-700/60">
            @forelse($latestNews as $n)
                <div class="px-5 py-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-white leading-snug line-clamp-2">
                                @if($n->url)
                                    <a href="{{ $n->url }}" target="_blank" class="hover:text-emerald-400 transition-colors">
                                        {{ $n->title }}
                                    </a>
                                @else
                                    {{ $n->title }}
                                @endif
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $n->country?->name ?? 'Global' }}
                                @if($n->category) · {{ $n->category }} @endif
                                · {{ $n->published_at?->diffForHumans() }}
                            </p>
                        </div>
                        @if($n->sentiment)
                            <span class="shrink-0 text-xs font-semibold
                                {{ $n->sentiment === 'Positive' ? 'text-emerald-400' :
                                  ($n->sentiment === 'Negative' ? 'text-red-400' : 'text-slate-400') }}">
                                {{ $n->sentiment }}
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="px-5 py-6 text-sm text-slate-500">No news data yet.</p>
            @endforelse
        </div>
    </div>

    {{-- Top Economies --}}
    <div class="rounded-xl border border-slate-700 bg-slate-800 shadow-lg shadow-black/20">
        <div class="flex items-center justify-between border-b border-slate-700 px-5 py-4">
            <h2 class="font-semibold text-white">💰 Top Economies by GDP</h2>
            <a href="{{ route('public.visualize.index') }}" class="text-xs text-sky-400 hover:text-sky-300">View chart →</a>
        </div>
        <div class="divide-y divide-slate-700/60">
            @forelse($topEconomies as $eco)
                <div class="flex items-start justify-between px-5 py-3">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-white">{{ $eco->country?->name ?? $eco->country_code }}</p>
                        <p class="text-xs text-slate-500">
                            Pop: {{ $eco->population ? number_format($eco->population) : 'N/A' }} | 
                            Inflasi: {{ $eco->inflation !== null ? number_format($eco->inflation, 2) . '%' : 'N/A' }}
                        </p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Ekspor: {{ $eco->exports ? '$' . number_format($eco->exports / 1000000000, 1) . 'B' : 'N/A' }} |
                            Impor: {{ $eco->imports ? '$' . number_format($eco->imports / 1000000000, 1) . 'B' : 'N/A' }}
                        </p>
                    </div>
                    <span class="ml-3 shrink-0 text-sm font-bold text-emerald-400">
                        ${{ number_format($eco->gdp / 1000000000000, 2) }}T
                    </span>
                </div>
            @empty
                <p class="px-5 py-6 text-sm text-slate-500">No economy data available.</p>
            @endforelse
        </div>
    </div>

</div>

{{-- ── Quick links ───────────────────────────────────────────── --}}
<div class="mt-8 rounded-xl border border-slate-700 bg-slate-800/50 p-6">
    <h2 class="mb-4 text-sm font-semibold text-slate-400 uppercase tracking-wider">Quick Navigation</h2>
    <div class="flex flex-wrap gap-3">
        @foreach([
            ['🌍 Countries',  'public.countries.index'],
            ['🌤 Weather',    'public.weather.index'],
            ['⚓ Ports',      'public.ports.index'],
            ['💱 Currency',   'public.currency.index'],
            ['📰 News',       'public.news.index'],
            ['⚖️ Compare',    'public.compare'],
            ['📊 Visualize',  'public.visualize.index'],
        ] as [$label, $route])
            <a href="{{ route($route) }}"
               class="rounded-lg border border-slate-700 bg-slate-800 px-4 py-2 text-sm text-slate-300 hover:border-emerald-600/50 hover:bg-slate-700 hover:text-white transition-colors">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

@endsection
