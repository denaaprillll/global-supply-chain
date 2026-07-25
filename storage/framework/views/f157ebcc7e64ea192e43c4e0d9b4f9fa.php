<?php $__env->startSection('title', 'Data Visualization Dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<link rel="stylesheet" href="<?php echo e(asset('css/user-dashboard.css')); ?>">
<style>
#risk-map {
    height: 480px;
    width: 100%;
    border-radius: 18px;
    z-index: 1;
}
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.visualize-card {
    animation: fadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="flower-decorations">
    <div class="flower-left">
        <img src="<?php echo e(asset('assets/bunga1.png')); ?>" alt="Decorative Flower">
    </div>
    <div class="flower-right">
        <img src="<?php echo e(asset('assets/bunga2.png')); ?>" alt="Decorative Flower">
    </div>
</div>

<div class="dashboard-content max-w-[1600px] mx-auto">
    
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-800">
            Analytics <span class="text-amber-600">Center</span>
        </h1>
        <p class="mt-2 text-slate-600">
            Real-time supply chain indicators, risk composition, and weather monitoring.
        </p>
    </div>

    
    <div class="mb-8 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
        <?php
            $stats = [
                ['Total Countries', $totalCountries, '🌍', 'text-blue-600', 'bg-blue-50'],
                ['Total Ports', $totalPorts, '🚢', 'text-cyan-600', 'bg-cyan-50'],
                ['Weather Records', $totalWeatherRecords, '🌡️', 'text-orange-600', 'bg-orange-50'],
                ['Economy Records', $totalEconomyRecords, '📊', 'text-emerald-600', 'bg-emerald-50'],
                ['Exchange Rates', $totalExchangeRates, '💱', 'text-amber-600', 'bg-amber-50'],
                ['News Articles', $totalNewsArticles, '📰', 'text-indigo-600', 'bg-indigo-50'],
                ['Risk Scores', $totalRiskScores, '⚠️', 'text-rose-600', 'bg-rose-50'],
            ];
        ?>
        <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $val, $emoji, $txtCls, $bgCls]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white border border-slate-100 rounded-2xl p-4 shadow-sm flex flex-col justify-between hover:shadow-md transition duration-300">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider"><?php echo e($label); ?></span>
                    <span class="inline-flex p-1.5 rounded-lg text-sm <?php echo e($bgCls); ?>"><?php echo e($emoji); ?></span>
                </div>
                <p class="text-2xl font-bold <?php echo e($txtCls); ?>"><?php echo e($val ?: '0'); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="mb-8 bg-white border border-slate-100 shadow-md rounded-[22px] overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/40 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Global Supply Chain Risk Map</h3>
                <p class="text-xs text-slate-500 font-medium">Risk scoring overlay on active monitoring coordinates</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-xs font-bold">
                <span class="flex items-center gap-1.5 text-emerald-600"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Low (< 35)</span>
                <span class="flex items-center gap-1.5 text-amber-600"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Medium (35 - 65)</span>
                <span class="flex items-center gap-1.5 text-rose-600"><span class="w-3 h-3 rounded-full bg-rose-500"></span> High (> 65)</span>
                <span class="flex items-center gap-1.5 text-slate-500"><span class="w-3 h-3 rounded-full bg-slate-400"></span> No Data</span>
            </div>
        </div>
        <div class="p-4 bg-slate-50/20">
            <div id="risk-map"></div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        
        <div class="bg-white border border-slate-100 shadow-md rounded-[22px] overflow-hidden flex flex-col justify-between">
            <div class="px-6 py-5 border-b border-slate-100 bg-red-50/30">
                <h3 class="text-lg font-bold text-slate-800">⚠️ Top 10 Highest Risk Countries</h3>
                <p class="text-xs text-slate-500 font-medium font-mono">ORDER BY total_score DESC</p>
            </div>
            <div class="p-6">
                <?php if($topHighestRisk->isEmpty()): ?>
                    <div class="text-center py-8 text-slate-400 italic">Data belum tersedia.</div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="text-xs text-slate-400 uppercase bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 rounded-l-lg">Rank</th>
                                    <th class="px-4 py-3">Country</th>
                                    <th class="px-4 py-3 rounded-r-lg text-right">Risk Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $topHighestRisk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="border-b border-slate-100 hover:bg-slate-50/50">
                                        <td class="px-4 py-3 font-bold text-slate-800"><?php echo e($loop->iteration); ?></td>
                                        <td class="px-4 py-3 flex items-center gap-2">
                                            <?php if($c->flag_url): ?>
                                                <img src="<?php echo e($c->flag_url); ?>" class="w-6 h-4 object-cover rounded border border-slate-100" alt="">
                                            <?php endif; ?>
                                            <span class="font-semibold text-slate-700"><?php echo e($c->name); ?></span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-extrabold text-red-600"><?php echo e(number_format($c->latestRiskScore->total_score, 1)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white border border-slate-100 shadow-md rounded-[22px] overflow-hidden flex flex-col justify-between">
            <div class="px-6 py-5 border-b border-slate-100 bg-emerald-50/30">
                <h3 class="text-lg font-bold text-slate-800">🌍 Top 10 Lowest Risk Countries</h3>
                <p class="text-xs text-slate-500 font-medium font-mono">ORDER BY total_score ASC</p>
            </div>
            <div class="p-6">
                <?php if($topLowestRisk->isEmpty()): ?>
                    <div class="text-center py-8 text-slate-400 italic">Data belum tersedia.</div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="text-xs text-slate-400 uppercase bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 rounded-l-lg">Rank</th>
                                    <th class="px-4 py-3">Country</th>
                                    <th class="px-4 py-3 rounded-r-lg text-right">Risk Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $topLowestRisk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="border-b border-slate-100 hover:bg-slate-50/50">
                                        <td class="px-4 py-3 font-bold text-slate-800"><?php echo e($loop->iteration); ?></td>
                                        <td class="px-4 py-3 flex items-center gap-2">
                                            <?php if($c->flag_url): ?>
                                                <img src="<?php echo e($c->flag_url); ?>" class="w-6 h-4 object-cover rounded border border-slate-100" alt="">
                                            <?php endif; ?>
                                            <span class="font-semibold text-slate-700"><?php echo e($c->name); ?></span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-extrabold text-emerald-600"><?php echo e(number_format($c->latestRiskScore->total_score, 1)); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 visualize-card">
        
        
        <div class="bg-white border border-slate-100 shadow-md rounded-[22px] overflow-hidden flex flex-col justify-between">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/40">
                <h3 class="text-lg font-bold text-slate-800">Risk Score Composition Breakdown</h3>
                <span class="text-xs text-slate-500 font-medium">Average risk score factors across all analyzed regions</span>
            </div>
            <div class="p-6">
                <?php if(!$riskComposition || ($riskComposition->weather == null && $riskComposition->economy == null)): ?>
                    <div class="text-center py-20 text-slate-400 italic">Data belum tersedia.</div>
                <?php else: ?>
                    <div class="h-80 w-full relative flex items-center justify-center">
                        <canvas id="risk-comp-chart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white border border-slate-100 shadow-md rounded-[22px] overflow-hidden flex flex-col justify-between">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/40">
                <h3 class="text-lg font-bold text-slate-800">Port Distribution Analytics</h3>
                <span class="text-xs text-slate-500 font-medium">Top 10 countries with the highest port counts</span>
            </div>
            <div class="p-6">
                <?php if($portData->isEmpty()): ?>
                    <div class="text-center py-20 text-slate-400 italic">Data belum tersedia.</div>
                <?php else: ?>
                    <div class="h-80 w-full relative">
                        <canvas id="port-dist-chart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white border border-slate-100 shadow-md rounded-[22px] overflow-hidden flex flex-col justify-between">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/40">
                <h3 class="text-lg font-bold text-slate-800">News Articles Category Distribution</h3>
                <span class="text-xs text-slate-500 font-medium">Supply chain articles filtered by category keywords</span>
            </div>
            <div class="p-6">
                <?php if($newsData->isEmpty()): ?>
                    <div class="text-center py-20 text-slate-400 italic">Data belum tersedia.</div>
                <?php else: ?>
                    <div class="h-80 w-full relative flex items-center justify-center">
                        <canvas id="news-cat-chart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white border border-slate-100 shadow-md rounded-[22px] overflow-hidden flex flex-col justify-between">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/40">
                <h3 class="text-lg font-bold text-slate-800">Exchange Rates Relative to USD</h3>
                <span class="text-xs text-slate-500 font-medium">Active currency exchange values versus United States Dollar</span>
            </div>
            <div class="p-6">
                <?php if($currencyData->isEmpty()): ?>
                    <div class="text-center py-20 text-slate-400 italic">Data belum tersedia.</div>
                <?php else: ?>
                    <div class="h-80 w-full relative">
                        <canvas id="currency-rates-chart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white border border-slate-100 shadow-md rounded-[22px] overflow-hidden flex flex-col justify-between">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/40">
                <h3 class="text-lg font-bold text-slate-800">Economy Indicators (GDP & Inflation)</h3>
                <span class="text-xs text-slate-500 font-medium">Core indicators of the top 10 economies by GDP</span>
            </div>
            <div class="p-6">
                <?php if($economyData->isEmpty()): ?>
                    <div class="text-center py-20 text-slate-400 italic">Data belum tersedia.</div>
                <?php else: ?>
                    <div class="h-80 w-full relative">
                        <canvas id="economy-metrics-chart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white border border-slate-100 shadow-md rounded-[22px] overflow-hidden flex flex-col justify-between">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/40">
                <h3 class="text-lg font-bold text-slate-800">Weather Risk Indicators Comparison</h3>
                <span class="text-xs text-slate-500 font-medium">Latest storm risk and weather variables of the top 10 countries</span>
            </div>
            <div class="p-6">
                <?php if($weatherData->isEmpty()): ?>
                    <div class="text-center py-20 text-slate-400 italic">Data belum tersedia.</div>
                <?php else: ?>
                    <div class="h-80 w-full relative">
                        <canvas id="weather-metrics-chart"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ─── Leaflet Risk Map ────────────────────────────────────────────────────
    const mapData = <?php echo json_encode($mapData, 15, 512) ?>;
    
    if (document.getElementById('risk-map')) {
        const map = L.map('risk-map', { zoomControl: false }).setView([15, 0], 2);
        L.control.zoom({ position: 'bottomright' }).addTo(map);
        
        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
            subdomains: 'abcd', 
            maxZoom: 19
        }).addTo(map);
        
        mapData.forEach(d => {
            if (d.lat === null || d.lng === null) return;
            
            // Map risk color
            let markerColor = '#94a3b8'; // Grey
            if (d.score !== null) {
                if (d.score < 35) markerColor = '#10b981'; // Green
                else if (d.score < 65) markerColor = '#f59e0b'; // Yellow
                else markerColor = '#ef4444'; // Red
            }
            
            const circle = L.circleMarker([d.lat, d.lng], {
                radius: d.score ? 6 + (d.score * 0.15) : 6,
                fillColor: markerColor,
                color: markerColor,
                weight: 1,
                opacity: 0.8,
                fillOpacity: 0.6
            }).addTo(map);
            
            const popupContent = `
                <div class="p-2 text-xs flex flex-col gap-1">
                    <div class="flex items-center gap-1.5 font-bold text-slate-800">
                        ${d.flag ? `<img src="${d.flag}" class="w-5 h-3.5 object-cover rounded border border-slate-100">` : ''}
                        <span>${d.name}</span>
                    </div>
                    <div class="border-t border-slate-100 mt-1 pt-1 text-slate-600">
                        Risk Score: <span class="font-bold text-slate-800">${d.score ? d.score.toFixed(1) : 'Data belum tersedia'}</span>
                    </div>
                    <div class="text-[10px] font-bold uppercase ${d.level === 'Critical' || d.level === 'High' ? 'text-red-600' : (d.level === 'Medium' ? 'text-amber-600' : 'text-emerald-600')}">
                        Level: ${d.level}
                    </div>
                </div>
            `;
            
            circle.bindPopup(popupContent);
            circle.bindTooltip(`<b>${d.name}</b>: ${d.score ? d.score.toFixed(1) : 'N/A'}`, {
                direction: 'top', 
                offset: [0, -5]
            });
        });
    }

    // ─── Chart.js Configuration Defaults ──────────────────────────────────────
    Chart.defaults.color = '#64748b';
    Chart.defaults.font.family = 'Inter, sans-serif';
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 8;
    Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(15, 23, 42, 0.9)';

    // 1. Risk Score Composition (Radar Chart)
    const compEl = document.getElementById('risk-comp-chart');
    if (compEl) {
        const rc = <?php echo json_encode($riskComposition, 15, 512) ?>;
        new Chart(compEl, {
            type: 'radar',
            data: {
                labels: ['Weather', 'Economy', 'Port', 'Political', 'Inflation', 'Currency', 'Disaster', 'Supply Chain'],
                datasets: [{
                    label: 'Avg Component Score',
                    data: [
                        rc ? parseFloat(rc.weather || 0) : 0,
                        rc ? parseFloat(rc.economy || 0) : 0,
                        rc ? parseFloat(rc.port || 0) : 0,
                        rc ? parseFloat(rc.political || 0) : 0,
                        rc ? parseFloat(rc.inflation || 0) : 0,
                        rc ? parseFloat(rc.currency || 0) : 0,
                        rc ? parseFloat(rc.disaster || 0) : 0,
                        rc ? parseFloat(rc.supply_chain || 0) : 0
                    ],
                    backgroundColor: 'rgba(245, 158, 11, 0.2)',
                    borderColor: 'rgba(245, 158, 11, 1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(245, 158, 11, 1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        angleLines: { color: 'rgba(148, 163, 184, 0.1)' },
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        pointLabels: { font: { size: 10, weight: 'bold' } },
                        suggestedMin: 0,
                        suggestedMax: 100
                    }
                }
            }
        });
    }

    // 2. Port Distribution Chart
    const portEl = document.getElementById('port-dist-chart');
    if (portEl) {
        const ports = <?php echo json_encode($portData, 15, 512) ?>;
        new Chart(portEl, {
            type: 'bar',
            data: {
                labels: ports.map(p => p.country?.name || 'Unknown'),
                datasets: [{
                    label: 'Number of Ports',
                    data: ports.map(p => p.total),
                    backgroundColor: 'rgba(6, 182, 212, 0.6)',
                    borderColor: 'rgba(6, 182, 212, 1)',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { color: 'rgba(148, 163, 184, 0.1)' }, ticks: { precision: 0 } }
                }
            }
        });
    }

    // 3. News Analytics Category Chart
    const newsEl = document.getElementById('news-cat-chart');
    if (newsEl) {
        const news = <?php echo json_encode($newsData, 15, 512) ?>;
        new Chart(newsEl, {
            type: 'doughnut',
            data: {
                labels: news.map(n => n.category || 'General'),
                datasets: [{
                    data: news.map(n => n.total),
                    backgroundColor: [
                        '#3b82f6', '#10b981', '#f59e0b', '#ef4444', 
                        '#8b5cf6', '#ec4899', '#14b8a6', '#64748b'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right' }
                }
            }
        });
    }

    // 4. Currency Exchange Rate vs USD
    const currencyEl = document.getElementById('currency-rates-chart');
    if (currencyEl) {
        const currencies = <?php echo json_encode($currencyData, 15, 512) ?>;
        new Chart(currencyEl, {
            type: 'bar',
            data: {
                labels: currencies.map(c => c.base_currency?.code || 'CUR'),
                datasets: [{
                    label: 'Exchange Rate vs 1 USD',
                    data: currencies.map(c => c.exchange_rate),
                    backgroundColor: 'rgba(16, 185, 129, 0.6)',
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { color: 'rgba(148, 163, 184, 0.1)' } }
                }
            }
        });
    }

    // 5. Economy Indicators (GDP & Inflation)
    const economyEl = document.getElementById('economy-metrics-chart');
    if (economyEl) {
        const economies = <?php echo json_encode($economyData, 15, 512) ?>;
        new Chart(economyEl, {
            type: 'bar',
            data: {
                labels: economies.map(e => e.country?.name || 'Unknown'),
                datasets: [
                    {
                        label: 'GDP ($ Billions)',
                        data: economies.map(e => (e.gdp || 0) / 1e9),
                        backgroundColor: 'rgba(59, 130, 246, 0.6)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Inflation (%)',
                        data: economies.map(e => e.inflation),
                        backgroundColor: 'rgba(239, 68, 68, 0.6)',
                        borderColor: 'rgba(239, 68, 68, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        position: 'left',
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        title: { display: true, text: 'GDP ($ Billions)' }
                    },
                    y1: {
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        title: { display: true, text: 'Inflation (%)' }
                    }
                }
            }
        });
    }

    // 6. Weather Risk Indicators
    const weatherEl = document.getElementById('weather-metrics-chart');
    if (weatherEl) {
        const weather = <?php echo json_encode($weatherData, 15, 512) ?>;
        new Chart(weatherEl, {
            type: 'bar',
            data: {
                labels: weather.map(w => w.country?.name || 'Unknown'),
                datasets: [
                    {
                        label: 'Storm Risk (%)',
                        data: weather.map(w => w.storm_risk),
                        backgroundColor: 'rgba(251, 146, 60, 0.6)',
                        borderColor: 'rgba(251, 146, 60, 1)',
                        borderWidth: 2,
                        borderRadius: 6
                    },
                    {
                        label: 'Temperature (°C)',
                        data: weather.map(w => w.temperature),
                        backgroundColor: 'rgba(14, 165, 233, 0.6)',
                        borderColor: 'rgba(14, 165, 233, 1)',
                        borderWidth: 2,
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { color: 'rgba(148, 163, 184, 0.1)' } }
                }
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/user/visualize/index.blade.php ENDPATH**/ ?>