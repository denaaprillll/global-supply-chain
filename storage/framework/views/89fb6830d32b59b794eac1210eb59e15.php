<?php $__env->startSection('title', 'Currency Impact Dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/user-dashboard.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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

<div class="dashboard-content">
    
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-800">
            Currency Impact <span class="text-amber-600">Dashboard</span>
        </h1>
        <p class="mt-2 text-slate-600">
            Exchange rate trends for world currencies vs USD with interactive charts.
        </p>
    </div>

    <?php
        // Build chart-ready data dari database countries dan currencies
        $chartItems = collect();
        foreach ($countries as $country) {
            $cur = $country->currency;
            if (! $cur) continue;

            // Ambil exchange rates dari database
            $usdCurrency = \App\Models\Currency::where('code', 'USD')->first();
            if (!$usdCurrency) continue;

            $rates = \App\Models\ExchangeRate::where('base_currency_id', $usdCurrency->id)
                ->where('target_currency_id', $cur->id)
                ->orderBy('recorded_at', 'desc')
                ->take(30)
                ->get(['recorded_at', 'exchange_rate', 'change_percentage']);

            if ($rates->count() < 2) continue;

            $chartItems->push([
                'country'  => $country->name,
                'code'     => $cur->code,
                'symbol'   => $cur->symbol,
                'name'     => $cur->name,
                'labels'   => $rates->reverse()->map(fn ($r) => $r->recorded_at->format('M d'))->values(),
                'data'     => $rates->reverse()->map(fn ($r) => $r->exchange_rate)->values(),
                'latest'   => $rates->first()->exchange_rate,
                'change'   => $rates->first()->change_percentage,
                'flag_url' => $country->flag_url,
            ]);
        }
    ?>

    
    <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
        <?php
        // Calculate correct stats from $chartItems that's actually used in the cards
        $activeRatesCount = $chartItems->where('latest', '>', 0)->count();
        $gainersCount = $chartItems->where('change', '>', 0)->count(); 
        $declinersCount = $chartItems->where('change', '<', 0)->count();
        ?>
        
        <?php $__currentLoopData = [
            ['total', 'Total Currencies', $chartItems->count(), '💱', 'border-blue-200', 'text-blue-600'],
            ['active', 'Active Rates', $activeRatesCount, '📈', 'border-emerald-200', 'text-emerald-600'],
            ['gainers', 'Gainers', $gainersCount, '🔼', 'border-green-200', 'text-green-600'],
            ['decliners', 'Decliners', $declinersCount, '🔽', 'border-red-200', 'text-red-600'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$type, $label, $value, $icon, $border, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="stat-card-glass <?php echo e($border); ?> group cursor-pointer hover:shadow-lg transition-all duration-300" 
                 data-card-type="<?php echo e($type); ?>" onclick="openSummaryModal('<?php echo e($type); ?>', '<?php echo e($label); ?>')">
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-2xl leading-none"><?php echo e($icon); ?></span>
                </div>
                <p class="text-3xl font-bold <?php echo e($color); ?>"><?php echo e(number_format($value)); ?></p>
                <p class="mt-1 text-sm text-slate-600"><?php echo e($label); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="mb-6 flex flex-wrap gap-4">
        <div class="flex-1 min-w-64 relative">
            <input id="currency-search" type="text" placeholder="Search currency or country..."
                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 pr-12 text-sm text-slate-800 placeholder-slate-500 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
            <button id="search-button" type="button" 
                    class="absolute right-2 top-1/2 -translate-y-1/2 p-2 text-slate-500 hover:text-amber-600 transition-colors">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </div>
        <select id="change-filter"
                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-800 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
            <option value="">All Changes</option>
            <option value="positive">Gaining (↗)</option>
            <option value="negative">Declining (↘)</option>
            <option value="stable">Stable (→)</option>
        </select>
        <span id="currency-count" class="self-center text-sm font-medium text-slate-600"></span>
    </div>

    
    <div id="currency-grid" class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
        <?php
            $chartData = collect();
        ?>
        
        <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($country->currency): ?>
                <?php
                    $currency = $country->currency;
                    $latestRate = $currency->exchangeRatesAsTarget->where('base_currency_id', $baseCur->id)->first();
                    
                    if (!$latestRate) continue;
                    
                    $historicalRates = $currency->exchangeRatesAsTarget
                        ->where('base_currency_id', $baseCur->id)
                        ->take(30)
                        ->sortBy('recorded_at');
                    
                    if ($historicalRates->isEmpty()) continue;
                    
                    $change = $latestRate->change_percentage ?? 0;
                    $changeClass = $change > 0 ? 'text-emerald-600' : ($change < 0 ? 'text-red-600' : 'text-slate-600');
                    $changeIcon = $change > 0 ? '↗️' : ($change < 0 ? '↘️' : '→');
                    $changeBg = $change > 0 ? 'bg-emerald-50 border-emerald-200' : ($change < 0 ? 'bg-red-50 border-red-200' : 'bg-slate-50 border-slate-200');
                    
                    $item = [
                        'country' => $country->name,
                        'code' => $currency->code,
                        'symbol' => $currency->symbol ?? $currency->code,
                        'name' => $currency->name,
                        'latest' => $latestRate->exchange_rate,
                        'change' => $change,
                        'flag_url' => $country->flag_url,
                        'labels' => $historicalRates->map(fn($r) => $r->recorded_at->format('M d'))->values(),
                        'data' => $historicalRates->map(fn($r) => $r->exchange_rate)->values(),
                    ];
                    
                    $chartData->push($item);
                ?>
                
                <div class="currency-card widget-card <?php echo e($changeBg); ?>"
                     data-name="<?php echo e(strtolower($item['country'] . ' ' . $item['code'] . ' ' . $item['name'])); ?>"
                     data-change="<?php echo e($item['change'] > 0 ? 'positive' : ($item['change'] < 0 ? 'negative' : 'stable')); ?>">
                    
                    
                    <div class="widget-header">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <?php if($item['flag_url']): ?>
                                    <img src="<?php echo e($item['flag_url']); ?>" class="h-6 w-8 rounded object-cover shadow-sm" alt="">
                                <?php endif; ?>
                                <div>
                                    <h3 class="font-semibold text-slate-800"><?php echo e($item['code']); ?></h3>
                                    <p class="text-xs text-slate-600"><?php echo e($item['country']); ?></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center gap-1 <?php echo e($changeClass); ?>">
                                    <span class="text-lg"><?php echo e($changeIcon); ?></span>
                                    <span class="font-bold"><?php echo e(number_format(abs($item['change']), 2)); ?>%</span>
                                </div>
                                <p class="text-xs text-slate-500">24h Change</p>
                            </div>
                        </div>
                    </div>

                    
                    <div class="widget-body py-4">
                        <div class="mb-4">
                            <div class="flex items-baseline justify-between">
                                <span class="text-sm text-slate-600">Current Rate</span>
                                <div class="text-right">
                                    <span class="text-2xl font-bold text-slate-800"><?php echo e($item['symbol']); ?><?php echo e(number_format($item['latest'], 4)); ?></span>
                                    <span class="text-sm text-slate-500 ml-1"><?php echo e($baseCur->code); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div style="position: relative; height: 200px;">
                            <canvas id="chart-<?php echo e($loop->index); ?>" width="400" height="200"></canvas>
                        </div>
                    </div>

                    
                    <div class="widget-footer">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-600"><?php echo e($item['name']); ?></span>
                            <a href="<?php echo e(route('user.currency.show', $currency->code)); ?>" class="text-blue-600 hover:text-blue-700 font-medium">View Details →</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <?php if($chartData->isEmpty()): ?>
        <div class="text-center py-16">
            <div class="mx-auto max-w-md">
                <div class="text-6xl mb-4">💱</div>
                <h3 class="text-lg font-semibold text-slate-800 mb-2">No Currency Data</h3>
                <p class="text-slate-600 text-sm">
                    No exchange rate data available. Sync currency data to see charts and trends.
                </p>
            </div>
        </div>
    <?php endif; ?>

    <div id="no-results" class="hidden text-center py-16">
        <div class="mx-auto max-w-md">
            <div class="text-6xl mb-4">🔍</div>
            <h3 class="text-lg font-semibold text-slate-800 mb-2">No Currencies Found</h3>
            <p class="text-slate-600 text-sm">Try adjusting your search or filter criteria.</p>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>



<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartData = <?php echo json_encode($chartData, 15, 512) ?>;
    const cards = Array.from(document.querySelectorAll('.currency-card'));
    const grid = document.getElementById('currency-grid');
    const noResults = document.getElementById('no-results');
    const currencyCount = document.getElementById('currency-count');

    // Initialize charts dari data database
    chartData.forEach((item, index) => {
        const ctx = document.getElementById(`chart-${index}`).getContext('2d');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: item.labels,
                datasets: [{
                    label: `${item.code} / USD`,
                    data: item.data,
                    borderColor: item.change > 0 ? '#10b981' : item.change < 0 ? '#ef4444' : '#64748b',
                    backgroundColor: item.change > 0 ? 'rgba(16,185,129,0.1)' : item.change < 0 ? 'rgba(239,68,68,0.1)' : 'rgba(100,116,139,0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    pointBackgroundColor: item.change > 0 ? '#10b981' : item.change < 0 ? '#ef4444' : '#64748b',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleColor: '#f1f5f9',
                        bodyColor: '#cbd5e1',
                        borderColor: '#334155',
                        borderWidth: 1,
                        cornerRadius: 6,
                        displayColors: false,
                        callbacks: {
                            title: (context) => context[0].label,
                            label: (context) => `${item.symbol || item.code}${context.parsed.y.toFixed(4)} USD`
                        }
                    }
                },
                scales: {
                    x: { 
                        grid: { color: 'rgba(148, 163, 184, 0.1)' }, 
                        ticks: { color: '#64748b', maxTicksLimit: 8, font: { size: 11 } }
                    },
                    y: { 
                        grid: { color: 'rgba(148, 163, 184, 0.1)' }, 
                        ticks: { color: '#64748b', font: { size: 11 }, callback: (value) => `${item.symbol || item.code}${value.toFixed(4)}` }
                    }
                },
                interaction: {
                    mode: 'index',
                    intersect: false,
                }
            }
        });
    });

    // Filter functionality
    function applyFilters() {
        const search = document.getElementById('currency-search').value.trim().toLowerCase();
        const changeFilter = document.getElementById('change-filter').value;

        const visible = cards.filter(card => {
            const nameMatch = search === '' || card.dataset.name.includes(search);
            const changeMatch = changeFilter === '' || card.dataset.change === changeFilter;
            return nameMatch && changeMatch;
        });

        // Show/hide cards
        cards.forEach(card => {
            const isVisible = visible.includes(card);
            card.style.display = isVisible ? '' : 'none';
        });

        // Update count and empty state
        const count = visible.length;
        currencyCount.textContent = `${count} currenc${count === 1 ? 'y' : 'ies'} shown`;
        
        if (count === 0 && cards.length > 0) {
            noResults.classList.remove('hidden');
            grid.style.display = 'none';
        } else {
            noResults.classList.add('hidden');
            grid.style.display = 'grid';
        }
    }

    // Bind filter events
    document.getElementById('currency-search').addEventListener('input', applyFilters);
    document.getElementById('change-filter').addEventListener('change', applyFilters);

    // Initial filter
    applyFilters();
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/user/currency/index.blade.php ENDPATH**/ ?>