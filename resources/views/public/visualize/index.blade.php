@extends('layouts.public')

@section('title', 'Data Visualization Dashboard')

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight text-white">Data Visualization Dashboard</h1>
        <p class="mt-2 text-sm text-slate-400">Global trends for GDP, Inflation, and Risk Scores.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        
        <!-- Top 10 GDP -->
        <div class="rounded-xl bg-slate-800 p-6 border border-slate-700 shadow-lg shadow-black/20">
            <h3 class="text-lg font-medium text-white mb-4 border-b border-slate-700 pb-2">Top 10 Economies by GDP</h3>
            <div class="h-64 w-full">
                <canvas id="gdp-chart"></canvas>
            </div>
        </div>

        <!-- Top 10 Risk Scores -->
        <div class="rounded-xl bg-slate-800 p-6 border border-slate-700 shadow-lg shadow-black/20">
            <h3 class="text-lg font-medium text-white mb-4 border-b border-slate-700 pb-2">Top Highest Risk Countries</h3>
            <div class="h-64 w-full">
                <canvas id="risk-chart"></canvas>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // GDP Chart
            const gdpCtx = document.getElementById('gdp-chart').getContext('2d');
            const gdpData = @json($economies);
            
            new Chart(gdpCtx, {
                type: 'bar',
                data: {
                    labels: gdpData.map(d => d.country.name),
                    datasets: [{
                        label: 'GDP (USD)',
                        data: gdpData.map(d => d.gdp),
                        backgroundColor: 'rgba(59, 130, 246, 0.7)', // blue-500
                        borderColor: '#3b82f6',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#94a3b8' } },
                        y: { grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#94a3b8' } }
                    }
                }
            });

            // Risk Chart
            const riskCtx = document.getElementById('risk-chart').getContext('2d');
            const riskData = @json($risks);
            
            new Chart(riskCtx, {
                type: 'bar',
                data: {
                    labels: riskData.map(d => d.country.name),
                    datasets: [{
                        label: 'Total Risk Score',
                        data: riskData.map(d => d.total_score),
                        backgroundColor: 'rgba(239, 68, 68, 0.7)', // red-500
                        borderColor: '#ef4444',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#94a3b8' } },
                        y: { grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#94a3b8', beginAtZero: true, max: 100 } }
                    }
                }
            });
        });
    </script>
@endsection
