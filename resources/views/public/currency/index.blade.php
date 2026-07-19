@extends('layouts.public')

@section('title', 'Currency Impact Dashboard')

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold tracking-tight text-white">Currency Impact Dashboard</h1>
    <p class="mt-2 text-sm text-slate-400">Exchange rate trends for world currencies vs USD.</p>
</div>

@php
    // Build chart-ready data: one card per country that has a currency with exchange rate history
    $chartItems = collect();
    foreach ($countries as $country) {
        $cur = $country->currency;
        if (! $cur) continue;

        $rates = \App\Models\ExchangeRate::where('base_currency_id', $cur->id)
            ->orderBy('recorded_at')
            ->take(30)
            ->get(['recorded_at', 'exchange_rate', 'change_percentage']);

        if ($rates->count() < 2) continue;

        $chartItems->push([
            'country'  => $country->name,
            'code'     => $cur->code,
            'symbol'   => $cur->symbol,
            'name'     => $cur->name,
            'labels'   => $rates->map(fn ($r) => $r->recorded_at->format('M d'))->values(),
            'data'     => $rates->map(fn ($r) => $r->exchange_rate)->values(),
            'latest'   => $rates->last()->exchange_rate,
            'change'   => $rates->last()->change_percentage,
        ]);
    }
@endphp

@if($chartItems->isEmpty())
    <div class="rounded-xl border border-slate-700 bg-slate-800 p-10 text-center text-slate-500">
        No exchange rate data available yet. Run
        <code class="text-slate-400">php artisan countries:sync --exchange</code> to import data.
    </div>
@else
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        @foreach($chartItems as $i => $item)
            <div class="rounded-xl border border-slate-700 bg-slate-800 p-6 shadow-lg shadow-black/20">

                <div class="mb-4 flex items-start justify-between border-b border-slate-700 pb-3">
                    <div>
                        <p class="font-semibold text-white text-base">{{ $item['country'] }}</p>
                        <p class="text-xs text-slate-400">{{ $item['name'] }} ({{ $item['code'] }}{{ $item['symbol'] ? ' · ' . $item['symbol'] : '' }})</p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-emerald-400">{{ number_format($item['latest'], 4) }}</p>
                        @if($item['change'] !== null)
                            <p class="text-xs {{ $item['change'] >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                {{ $item['change'] >= 0 ? '▲' : '▼' }}
                                {{ number_format(abs($item['change']), 2) }}%
                            </p>
                        @endif
                        <p class="text-xs text-slate-500 mt-0.5">vs USD</p>
                    </div>
                </div>

                <div class="h-48 w-full">
                    <canvas id="chart-{{ $i }}"></canvas>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        new Chart(document.getElementById('chart-{{ $i }}').getContext('2d'), {
                            type: 'line',
                            data: {
                                labels: @json($item['labels']),
                                datasets: [{
                                    label: '{{ $item['code'] }} / USD',
                                    data: @json($item['data']),
                                    borderColor: '#10b981',
                                    backgroundColor: 'rgba(16,185,129,0.08)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.3,
                                    pointRadius: 2,
                                    pointHoverRadius: 5,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: { legend: { display: false } },
                                scales: {
                                    x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#94a3b8', maxTicksLimit: 6 } },
                                    y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#94a3b8' } }
                                }
                            }
                        });
                    });
                </script>
            </div>
        @endforeach
    </div>
@endif

@endsection
