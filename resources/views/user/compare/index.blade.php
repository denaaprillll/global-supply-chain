@extends('layouts.user')

@section('title', 'Country Comparison Engine')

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
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-800">
            Country <span class="text-amber-600">Comparison Engine</span>
        </h1>
        <p class="mt-2 text-slate-600">Compare economic, weather, and risk indicators side-by-side.</p>
    </div>

    {{-- ── Selection Form ──────────────────────────────────────────── --}}
    <form method="GET" action="{{ route('user.compare.index') }}" class="mb-8">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Country 1</label>
                <select name="country1" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-slate-800 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    <option value="">Select Country</option>
                    @foreach($countries ?? [] as $c)
                        <option value="{{ $c->iso2 }}" @selected(request('country1') == $c->iso2)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Country 2</label>
                <select name="country2" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-slate-800 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    <option value="">Select Country</option>
                    @foreach($countries ?? [] as $c)
                        <option value="{{ $c->iso2 }}" @selected(request('country2') == $c->iso2)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full rounded-lg bg-amber-600 px-6 py-2 font-semibold text-white transition hover:bg-amber-500">
                    Compare Countries
                </button>
            </div>
        </div>
    </form>

@if($country1 && $country2)

    {{-- ── Side-by-side cards ── --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        @foreach([$country1, $country2] as $country)
            @php
                $risk    = $country->riskScores->sortByDesc('calculated_at')->first();
                $eco     = $country->economies->sortByDesc('year')->first();
                $weather = $country->weatherRecords->sortByDesc('recorded_at')->first();
                $cur     = $country->currency;
                $rate    = $cur ? \App\Models\ExchangeRate::where('base_currency_id', $cur->id)
                                    ->orderByDesc('recorded_at')->first() : null;
            @endphp
            <div class="rounded-xl border border-slate-700 bg-slate-800 shadow-lg shadow-black/20">

                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-700 px-6 py-5">
                    <div class="flex items-center gap-3">
                        @if($country->flag_url)
                            <img src="{{ $country->flag_url }}" class="h-7 rounded shadow" alt="">
                        @endif
                        <div>
                            <p class="text-xl font-bold text-white">{{ $country->name }}</p>
                            <p class="text-xs text-slate-400">{{ $country->region }}</p>
                        </div>
                    </div>
                    @if($risk)
                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold
                            {{ $risk->risk_level === 'Critical' ? 'border-red-500/30 bg-red-500/10 text-red-400' :
                              ($risk->risk_level === 'High'     ? 'border-orange-500/30 bg-orange-500/10 text-orange-400' :
                              ($risk->risk_level === 'Medium'   ? 'border-amber-500/30 bg-amber-500/10 text-amber-400' :
                                                                  'border-emerald-500/30 bg-emerald-500/10 text-emerald-400')) }}">
                            {{ $risk->risk_level }}
                        </span>
                    @endif
                </div>

                <dl class="divide-y divide-slate-700/60 text-sm">
                    {{-- Risk Score --}}
                    <div class="flex items-center justify-between px-6 py-3">
                        <dt class="text-slate-400">Risk Score</dt>
                        <dd class="font-bold {{ $risk && $risk->total_score > 60 ? 'text-red-400' : ($risk && $risk->total_score > 30 ? 'text-amber-400' : 'text-emerald-400') }}">
                            {{ $risk ? number_format($risk->total_score, 1) . ' / 100' : 'N/A' }}
                        </dd>
                    </div>

                    {{-- GDP --}}
                    <div class="flex items-center justify-between px-6 py-3">
                        <dt class="text-slate-400">GDP (USD)</dt>
                        <dd class="font-semibold text-white">
                            {{ $eco && $eco->gdp ? '$' . number_format($eco->gdp / 1e9, 1) . 'B' : 'N/A' }}
                        </dd>
                    </div>

                    {{-- Inflation --}}
                    <div class="flex items-center justify-between px-6 py-3">
                        <dt class="text-slate-400">Inflation</dt>
                        <dd class="font-semibold {{ $eco && $eco->inflation > 5 ? 'text-red-400' : 'text-white' }}">
                            {{ $eco && $eco->inflation !== null ? number_format($eco->inflation, 1) . '%' : 'N/A' }}
                        </dd>
                    </div>

                    {{-- Economic Growth --}}
                    <div class="flex items-center justify-between px-6 py-3">
                        <dt class="text-slate-400">Economic Growth</dt>
                        <dd class="font-semibold {{ $eco && $eco->economic_growth < 0 ? 'text-red-400' : 'text-emerald-400' }}">
                            {{ $eco && $eco->economic_growth !== null ? number_format($eco->economic_growth, 1) . '%' : 'N/A' }}
                        </dd>
                    </div>

                    {{-- Storm Risk --}}
                    <div class="flex items-center justify-between px-6 py-3">
                        <dt class="text-slate-400">Storm Risk</dt>
                        <dd class="font-semibold {{ $weather && $weather->storm_risk >= 50 ? 'text-red-400' : ($weather && $weather->storm_risk >= 20 ? 'text-amber-400' : 'text-emerald-400') }}">
                            {{ $weather ? $weather->storm_risk . '%' : 'N/A' }}
                        </dd>
                    </div>

                    {{-- Temperature --}}
                    <div class="flex items-center justify-between px-6 py-3">
                        <dt class="text-slate-400">Temperature</dt>
                        <dd class="font-semibold text-white">
                            {{ $weather ? number_format($weather->temperature, 1) . ' °C' : 'N/A' }}
                        </dd>
                    </div>

                    {{-- Currency --}}
                    <div class="flex items-center justify-between px-6 py-3">
                        <dt class="text-slate-400">Currency</dt>
                        <dd class="font-semibold text-white">
                            {{ $cur ? $cur->code . ($cur->symbol ? ' (' . $cur->symbol . ')' : '') : 'N/A' }}
                        </dd>
                    </div>

                    {{-- Exchange Rate --}}
                    <div class="flex items-center justify-between px-6 py-3">
                        <dt class="text-slate-400">Rate vs USD</dt>
                        <dd class="font-semibold text-emerald-400">
                            {{ $rate ? number_format($rate->exchange_rate, 4) : 'N/A' }}
                        </dd>
                    </div>

                    {{-- Population --}}
                    <div class="flex items-center justify-between px-6 py-3">
                        <dt class="text-slate-400">Population</dt>
                        <dd class="font-semibold text-white">
                            {{ isset($country->latestEconomy->population) ? number_format($country->latestEconomy->population) : 'N/A' }}
                        </dd>
                    </div>
                </dl>

                <div class="px-6 py-4 border-t border-slate-700">
                    <a href="{{ route('user.countries.show', $country->iso2) }}"
                       class="text-xs font-medium text-sky-400 hover:text-sky-300">
                        Full detail →
                    </a>
                </div>
            </div>
        @endforeach
    </div>

@elseif(request('country1') || request('country2'))
    <div class="rounded-xl border border-slate-700 bg-slate-800 p-8 text-center text-slate-400">
        Please select two valid countries to compare.
    </div>
@endif

@endsection
