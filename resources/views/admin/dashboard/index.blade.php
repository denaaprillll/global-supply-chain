@extends('layouts.app')

@section('title', 'Dashboard — Global Supply Chain')
@section('page_title', 'Dashboard')

@section('content')

{{-- ── Stat Cards ─────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 gap-4 sm:grid-cols-3 xl:grid-cols-6 mb-8">

    {{-- Countries --}}
    <div class="rounded-xl bg-slate-800 border border-slate-700 px-5 py-4 flex items-center gap-4">
        <span class="text-3xl">🌍</span>
        <div>
            <p class="text-2xl font-bold text-white">{{ number_format($stats['countries']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Active Countries</p>
        </div>
    </div>

    {{-- High Risk --}}
    <div class="rounded-xl bg-slate-800 border border-slate-700 px-5 py-4 flex items-center gap-4">
        <span class="text-3xl">⚠️</span>
        <div>
            <p class="text-2xl font-bold text-red-400">{{ number_format($stats['high_risk']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">High / Critical Risk</p>
        </div>
    </div>

    {{-- Weather Alerts --}}
    <div class="rounded-xl bg-slate-800 border border-slate-700 px-5 py-4 flex items-center gap-4">
        <span class="text-3xl">🌩</span>
        <div>
            <p class="text-2xl font-bold text-amber-400">{{ number_format($stats['weather_alerts']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Storm Alerts (≥50%)</p>
        </div>
    </div>

    {{-- Disasters --}}
    <div class="rounded-xl bg-slate-800 border border-slate-700 px-5 py-4 flex items-center gap-4">
        <span class="text-3xl">🌋</span>
        <div>
            <p class="text-2xl font-bold text-orange-400">{{ number_format($stats['disasters']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Disasters (30 days)</p>
        </div>
    </div>

    {{-- Ports --}}
    <div class="rounded-xl bg-slate-800 border border-slate-700 px-5 py-4 flex items-center gap-4">
        <span class="text-3xl">⚓</span>
        <div>
            <p class="text-2xl font-bold text-sky-400">{{ number_format($stats['ports']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Sea Ports</p>
        </div>
    </div>

    {{-- Economies --}}
    <div class="rounded-xl bg-slate-800 border border-slate-700 px-5 py-4 flex items-center gap-4">
        <span class="text-3xl">💰</span>
        <div>
            <p class="text-2xl font-bold text-emerald-400">{{ number_format($stats['economies']) }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Economies Synced</p>
        </div>
    </div>

</div>

{{-- ── Bottom Grid ─────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Top Risk Countries ──────────────────────────────────────── --}}
    <div class="xl:col-span-2 rounded-xl bg-slate-800 border border-slate-700">

        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-700">
            <h2 class="text-sm font-semibold text-white">Top Risk Countries</h2>
            <a href="{{ route('admin.countries.index') }}"
               class="text-xs text-sky-400 hover:text-sky-300 transition-colors">
                View all →
            </a>
        </div>

        @if($topRisk->isEmpty())
            <p class="px-5 py-8 text-sm text-slate-500 text-center">
                No risk scores yet. Run <code class="text-slate-400">php artisan countries:sync --risk</code> to generate scores.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-xs text-slate-500 uppercase tracking-wider border-b border-slate-700">
                            <th class="px-5 py-3 text-left font-medium">Country</th>
                            <th class="px-5 py-3 text-left font-medium">Region</th>
                            <th class="px-5 py-3 text-right font-medium">Score</th>
                            <th class="px-5 py-3 text-center font-medium">Level</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        @foreach($topRisk as $score)
                            <tr class="hover:bg-slate-700/30 transition-colors">
                                <td class="px-5 py-3 text-slate-200 font-medium">
                                    <a href="{{ route('admin.countries.show', $score->country) }}"
                                       class="hover:text-sky-400 transition-colors">
                                        @if($score->country?->flag_url)
                                            <img src="{{ $score->country->flag_url }}"
                                                 alt="" class="inline w-5 h-3.5 object-cover rounded-sm mr-2">
                                        @endif
                                        {{ $score->country?->name ?? '—' }}
                                    </a>
                                </td>
                                <td class="px-5 py-3 text-slate-400">
                                    {{ $score->country?->region ?? '—' }}
                                </td>
                                <td class="px-5 py-3 text-right font-mono font-semibold text-white">
                                    {{ number_format($score->total_score, 1) }}
                                </td>
                                <td class="px-5 py-3 text-center">
                                    @include('partials.risk-badge', ['level' => $score->risk_level])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>

    {{-- Right column ─────────────────────────────────────────────── --}}
    <div class="flex flex-col gap-6">

        {{-- Recent Disasters --}}
        <div class="rounded-xl bg-slate-800 border border-slate-700">
            <div class="px-5 py-4 border-b border-slate-700">
                <h2 class="text-sm font-semibold text-white">Recent Earthquakes</h2>
            </div>

            @if($recentDisasters->isEmpty())
                <p class="px-5 py-6 text-sm text-slate-500 text-center">No data yet.</p>
            @else
                <ul class="divide-y divide-slate-700/50">
                    @foreach($recentDisasters as $d)
                        <li class="px-5 py-3">
                            <p class="text-sm text-slate-200 font-medium leading-snug">
                                {{ Str::limit($d->place, 40) }}
                            </p>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="text-xs text-slate-400">
                                    M{{ number_format($d->magnitude, 1) }}
                                </span>
                                @if($d->tsunami)
                                    <span class="text-xs text-cyan-400">🌊 Tsunami</span>
                                @endif
                                <span class="text-xs text-slate-500 ml-auto">
                                    {{ $d->occurred_at?->diffForHumans() }}
                                </span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Recent Weather --}}
        <div class="rounded-xl bg-slate-800 border border-slate-700">
            <div class="px-5 py-4 border-b border-slate-700">
                <h2 class="text-sm font-semibold text-white">Recent Weather</h2>
            </div>

            @if($recentWeather->isEmpty())
                <p class="px-5 py-6 text-sm text-slate-500 text-center">No data yet.</p>
            @else
                <ul class="divide-y divide-slate-700/50">
                    @foreach($recentWeather as $w)
                        <li class="px-5 py-3 flex items-center justify-between gap-2">
                            <div>
                                <p class="text-sm text-slate-200 font-medium">
                                    {{ $w->country?->name ?? $w->city }}
                                </p>
                                <p class="text-xs text-slate-400 mt-0.5">
                                    {{ $w->weather_status }} · {{ $w->temperature }}°C
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-semibold
                                    {{ $w->storm_risk >= 75 ? 'text-red-400' : ($w->storm_risk >= 50 ? 'text-amber-400' : 'text-emerald-400') }}">
                                    {{ $w->storm_risk }}%
                                </p>
                                <p class="text-xs text-slate-500">storm risk</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Top Economies --}}
        <div class="rounded-xl bg-slate-800 border border-slate-700">
            <div class="px-5 py-4 border-b border-slate-700">
                <h2 class="text-sm font-semibold text-white">Top Economies (GDP)</h2>
            </div>

            @if($topEconomies->isEmpty())
                <p class="px-5 py-6 text-sm text-slate-500 text-center">No data yet.</p>
            @else
                <ul class="divide-y divide-slate-700/50">
                    @foreach($topEconomies as $eco)
                        <li class="px-5 py-3 flex items-center justify-between gap-2">
                            <div>
                                <p class="text-sm text-slate-200 font-medium">
                                    {{ $eco->country?->name ?? $eco->country_code }}
                                </p>
                                <p class="text-xs text-slate-400 mt-0.5">
                                    Pop: {{ $eco->population ? number_format($eco->population) : 'N/A' }} | 
                                    Inf: {{ $eco->inflation !== null ? number_format($eco->inflation, 2) . '%' : 'N/A' }}
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-semibold text-emerald-400">
                                    ${{ number_format($eco->gdp / 1000000000000, 2) }}T
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

    </div>

</div>

@endsection
