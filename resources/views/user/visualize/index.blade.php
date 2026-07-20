@extends('layouts.user')

@section('title', 'Data Visualization Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            Data <span class="text-amber-600">Visualization</span>
        </h1>
        <p class="mt-2 text-slate-600">
            Interactive charts and graphs showing global trends for GDP, inflation, currency, and risk scores.
        </p>
    </div>

    {{-- ── Chart Controls ────────────────────────────────────────── --}}
    <div class="mb-6 widget-card">
        <div class="widget-header">
            <h3 class="widget-title">📊 Chart Options</h3>
        </div>
        <div class="widget-body">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Chart Type</label>
                    <select id="chart-type"
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                        <option value="bar">Bar Chart</option>
                        <option value="line">Line Chart</option>
                        <option value="doughnut">Doughnut Chart</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Data Metric</label>
                    <select id="data-metric"
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                        <option value="gdp">GDP (Billions)</option>
                        <option value="inflation">Inflation Rate (%)</option>
                        <option value="risk">Risk Score</option>
                        <option value="population">Population</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Countries Count</label>
                    <select id="countries-count"
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
                        <option value="10">Top 10</option>
                        <option value="15">Top 15</option>
                        <option value="20">Top 20</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button id="update-chart"
                            class="w-full rounded-lg bg-amber-600 hover:bg-amber-700 px-4 py-2 font-semibold text-white transition-colors">
                        Update Chart
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Charts Grid ───────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        
        {{-- GDP Chart --}}
        <div class="widget-card">
            <div class="widget-header bg-blue-50">
                <h3 class="widget-title">💰 Top Economies by GDP</h3>
                <span class="text-xs text-slate-500">Gross Domestic Product in Billions USD</span>
            </div>
            <div class="widget-body py-6">
                <div class="h-80 w-full">
                    <canvas id="gdp-chart"></canvas>
                </div>
            </div>
        </div>

        {{-- Risk Scores Chart --}}
        <div class="widget-card">
            <div class="widget-header bg-red-50">
                <h3 class="widget-title">⚠️ Highest Risk Countries</h3>
                <span class="text-xs text-slate-500">Supply Chain Risk Scores (0-100)</span>
            </div>
            <div class="widget-body py-6">
                <div class="h-80 w-full">
                    <canvas id="risk-chart"></canvas>
                </div>
            </div>
        </div>

        {{-- Inflation Chart --}}
        <div class="widget-card">
            <div class="widget-header bg-orange-50">
                <h3 class="widget-title">📈 Inflation Rates</h3>
                <span class="text-xs text-slate-500">Current inflation rates by country</span>
            </div>
            <div class="widget-body py-6">
                <div class="h-80 w-full">
                    <canvas id="inflation-chart"></canvas>
                </div>
            </div>
        </div>

        {{-- Currency Trends Chart --}}
        <div class="widget-card">
            <div class="widget-header bg-green-50">
                <h3 class="widget-title">💱 Currency Trends</h3>
                <span class="text-xs text-slate-500">Exchange rate changes vs USD (%)</span>
            </div>
            <div class="widget-body py-6">
                <div class="h-80 w-full">
                    <canvas id="currency-chart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Summary Statistics ───────────────────────────────────── --}}
    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-4">
        @foreach([
            ['Countries Analyzed', count($economies ?? []), '🌍', 'border-blue-200', 'text-blue-600'],
            ['Avg Risk Score', number_format(collect($riskScores ?? [])->avg('total_score') ?? 0, 1), '⚠️', 'border-red-200', 'text-red-600'],
            ['Avg Inflation', number_format(collect($economies ?? [])->avg('inflation_rate') ?? 0, 2) . '%', '📊', 'border-orange-200', 'text-orange-600'],
            ['Total GDP', '$' . number_format(collect($economies ?? [])->sum('gdp') / 1000000000000, 1) . 'T', '💰', 'border-emerald-200', 'text-emerald-600'],
        ] as [$label, $value, $icon, $border, $color])
            <div class="stat-card-glass {{ $border }} group">
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-2xl leading-none">{{ $icon }}</span>
                </div>
                <p class="text-2xl font-bold {{ $color }}">{{ $value }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $label }}</p>
            </div>
        @endforeach
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data from backend
    const economies = @json($economies ?? []);
    const riskScores = @json($risks ?? []);

    // Chart configurations
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    color: '#64748b',
                    font: { size: 12 }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(15, 23, 42, 0.9)',
                titleColor: '#f1f5f9',
                bodyColor: '#cbd5e1',
                borderColor: '#334155',
                borderWidth: 1,
                cornerRadius: 6,
            }
        },
        scales: {
            x: {
                grid: { color: 'rgba(148, 163, 184, 0.1)' },
                ticks: { color: '#64748b', font: { size: 11 } }
            },
            y: {
                grid: { color: 'rgba(148, 163, 184, 0.1)' },
                ticks: { color: '#64748b', font: { size: 11 } }
            }
        }
    };

    // GDP Chart
    const gdpCtx = document.getElementById('gdp-chart').getContext('2d');
    new Chart(gdpCtx, {
        type: 'bar',
        data: {
            labels: economies.slice(0, 10).map(e => e.country?.name || 'Unknown'),
            datasets: [{
                label: 'GDP (Billions USD)',
                data: economies.slice(0, 10).map(e => (e.gdp || 0) / 1000000000),
                backgroundColor: 'rgba(59, 130, 246, 0.6)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 2,
                borderRadius: 4,
            }]
        },
        options: chartOptions
    });

    // Risk Chart
    const riskCtx = document.getElementById('risk-chart').getContext('2d');
    new Chart(riskCtx, {
        type: 'bar',
        data: {
            labels: riskScores.slice(0, 10).map(r => r.country?.name || 'Unknown'),
            datasets: [{
                label: 'Risk Score',
                data: riskScores.slice(0, 10).map(r => r.total_score || 0),
                backgroundColor: 'rgba(239, 68, 68, 0.6)',
                borderColor: 'rgba(239, 68, 68, 1)',
                borderWidth: 2,
                borderRadius: 4,
            }]
        },
        options: chartOptions
    });

    // Inflation Chart
    const inflationCtx = document.getElementById('inflation-chart').getContext('2d');
    new Chart(inflationCtx, {
        type: 'line',
        data: {
            labels: economies.slice(0, 10).map(e => e.country?.name || 'Unknown'),
            datasets: [{
                label: 'Inflation Rate (%)',
                data: economies.slice(0, 10).map(e => e.inflation_rate || 0),
                backgroundColor: 'rgba(251, 146, 60, 0.2)',
                borderColor: 'rgba(251, 146, 60, 1)',
                borderWidth: 3,
                fill: true,
                tension: 0.3,
                pointRadius: 5,
                pointHoverRadius: 8,
                pointBackgroundColor: 'rgba(251, 146, 60, 1)',
            }]
        },
        options: chartOptions
    });

    // Currency Chart (showing exchange rate changes)
    const currencyCtx = document.getElementById('currency-chart').getContext('2d');
    const mockCurrencyData = economies.slice(0, 10).map((e, i) => ({
        country: e.country?.name || 'Unknown',
        change: (Math.random() - 0.5) * 20 // Mock data: -10% to +10%
    }));

    new Chart(currencyCtx, {
        type: 'bar',
        data: {
            labels: mockCurrencyData.map(c => c.country),
            datasets: [{
                label: 'Exchange Rate Change (%)',
                data: mockCurrencyData.map(c => c.change),
                backgroundColor: mockCurrencyData.map(c => 
                    c.change > 0 ? 'rgba(34, 197, 94, 0.6)' : 'rgba(239, 68, 68, 0.6)'
                ),
                borderColor: mockCurrencyData.map(c => 
                    c.change > 0 ? 'rgba(34, 197, 94, 1)' : 'rgba(239, 68, 68, 1)'
                ),
                borderWidth: 2,
                borderRadius: 4,
            }]
        },
        options: chartOptions
    });

    // Chart update functionality
    document.getElementById('update-chart').addEventListener('click', function() {
        const chartType = document.getElementById('chart-type').value;
        const dataMetric = document.getElementById('data-metric').value;
        const countLimit = parseInt(document.getElementById('countries-count').value);

        console.log(`Updating charts: ${chartType}, ${dataMetric}, ${countLimit} countries`);
        // This would typically make an AJAX request to get updated data
    });
});
</script>
@endpush
