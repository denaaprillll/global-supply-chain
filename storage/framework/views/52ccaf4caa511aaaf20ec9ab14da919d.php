<?php $__env->startSection('title', $country->name . ' — Country Details'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/user-dashboard.css')); ?>">
<style>
/* ── DaisyRisk Country Detail Page ──────────────────────────── */

/* Page wrapper with decorative flowers */
.cd-page {
    position: relative;
    min-height: 100vh;
}
.cd-page::before, .cd-page::after {
    content: '';
    position: fixed;
    background-size: contain;
    background-repeat: no-repeat;
    pointer-events: none;
    z-index: 0;
    opacity: 0.05;
}
.cd-page::before {
    background-image: url('<?php echo e(asset('assets/bunga1.png')); ?>');
    width: 340px; height: 340px;
    bottom: -80px; left: -80px;
}
.cd-page::after {
    background-image: url('<?php echo e(asset('assets/bunga2.png')); ?>');
    width: 280px; height: 280px;
    bottom: -60px; right: -60px;
}

/* Card base */
.cd-card {
    background: #ffffff;
    border: 1px solid #e9ecef;
    border-radius: 18px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.055);
    overflow: hidden;
    position: relative;
    z-index: 1;
    transition: box-shadow 0.2s, transform 0.2s;
}
.cd-card:hover { box-shadow: 0 6px 28px rgba(0,0,0,0.09); }

.cd-card-header {
    padding: 18px 24px 14px;
    border-bottom: 1px solid #f1f3f5;
    display: flex;
    align-items: center;
    gap: 10px;
}
.cd-card-title {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    letter-spacing: -0.01em;
}
.cd-card-body { padding: 20px 24px; }

/* Section labels */
.cd-section-label {
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #94a3b8;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.cd-section-label::before {
    content: '';
    display: inline-block;
    width: 3px; height: 14px;
    background: #f59e0b;
    border-radius: 2px;
}

/* Stat cells */
.cd-stat-cell {
    background: #f8fafc;
    border: 1px solid #f1f3f5;
    border-radius: 12px;
    padding: 12px 14px;
    transition: background 0.15s;
}
.cd-stat-cell:hover { background: #f1f5f9; }
.cd-stat-label { font-size: 10px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px; }
.cd-stat-value { font-size: 16px; font-weight: 700; color: #1e293b; line-height: 1.2; }
.cd-stat-value.sm { font-size: 13px; }
.cd-stat-value.na { color: #cbd5e1; font-style: italic; }

/* Risk bar */
.cd-bar-track { height: 6px; background: #f1f5f9; border-radius: 4px; overflow: hidden; margin-top: 4px; }
.cd-bar-fill  { height: 100%; border-radius: 4px; transition: width 0.6s ease; }

/* Badge */
.cd-badge {
    display: inline-flex; align-items: center; justify-content: center;
    padding: 3px 12px; border-radius: 99px;
    font-size: 11px; font-weight: 700;
    letter-spacing: 0.04em;
}

/* Hero banner */
.cd-hero {
    background: #ffffff;
    border: 1px solid #e9ecef;
    border-radius: 20px;
    box-shadow: 0 2px 24px rgba(0,0,0,0.06);
    padding: 28px 32px;
    position: relative;
    z-index: 1;
    overflow: hidden;
}
.cd-hero::before {
    content: '';
    position: absolute;
    top: 0; right: 0; bottom: 0;
    width: 40%;
    background: linear-gradient(135deg, transparent 0%, rgba(251,191,36,0.06) 100%);
    pointer-events: none;
}

/* Buttons */
.cd-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 18px; border-radius: 10px;
    font-size: 13px; font-weight: 600;
    transition: all 0.2s;
    cursor: pointer; border: 1px solid;
    text-decoration: none;
}
.cd-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.cd-btn-primary { background: #f59e0b; border-color: #d97706; color: #fff; }
.cd-btn-primary:hover { background: #d97706; }
.cd-btn-outline { background: #fff; border-color: #e2e8f0; color: #475569; }
.cd-btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
.cd-btn-danger  { background: #fff; border-color: #fca5a5; color: #dc2626; }
.cd-btn-danger:hover  { background: #fef2f2; }
.cd-btn-success { background: #fff; border-color: #86efac; color: #16a34a; }
.cd-btn-success:hover { background: #f0fdf4; }

/* Weather icon bg based on condition */
.wx-banner { border-radius: 14px; padding: 18px 20px; display: flex; align-items: center; gap: 16px; }
.wx-banner.clear        { background: linear-gradient(135deg, #fef9c3, #fef3c7); }
.wx-banner.cloudy       { background: linear-gradient(135deg, #e0f2fe, #bae6fd); }
.wx-banner.rain         { background: linear-gradient(135deg, #dbeafe, #bfdbfe); }
.wx-banner.storm        { background: linear-gradient(135deg, #fee2e2, #fecaca); }
.wx-banner.snow         { background: linear-gradient(135deg, #e0f2fe, #f0f9ff); }
.wx-banner.fog          { background: linear-gradient(135deg, #f1f5f9, #e2e8f0); }

/* Port table */
.cd-port-table { border-collapse: collapse; width: 100%; font-size: 13px; }
.cd-port-table thead th {
    background: #f8fafc; color: #64748b;
    font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em;
    padding: 10px 16px; border-bottom: 1px solid #e9ecef; text-align: left;
}
.cd-port-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background 0.12s; }
.cd-port-table tbody tr:hover { background: #f8fafc; }
.cd-port-table tbody td { padding: 11px 16px; color: #374151; }

/* Overview icon stat */
.cd-overview-item {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 14px 0; border-bottom: 1px solid #f1f5f9;
}
.cd-overview-item:last-child { border-bottom: none; }
.cd-overview-icon {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.cd-overview-label { font-size: 11px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
.cd-overview-val   { font-size: 14px; color: #1e293b; font-weight: 700; margin-top: 1px; }

/* Econ metric card */
.cd-econ-metric {
    background: #f8fafc; border: 1px solid #f1f3f5;
    border-radius: 14px; padding: 14px 16px;
    display: flex; flex-direction: column; gap: 6px;
}
.cd-econ-icon { font-size: 22px; }
.cd-econ-label { font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.07em; }
.cd-econ-value { font-size: 18px; font-weight: 800; color: #1e293b; line-height: 1.15; }

/* Responsive */
@media (max-width: 768px) {
    .cd-hero { padding: 20px; }
    .cd-card-body { padding: 16px; }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php
    /* ── Pre-compute commonly used values ── */
    $economy  = $country->latestEconomy;
    $weather  = $country->latestWeather;
    $risk     = $country->latestRiskScore;
    $currency = $country->currency;
    $ports    = $country->ports->sortBy('port_name');

    /* Population from economy table */
    $population = isset($economy->population) ? number_format($economy->population) : 'N/A';

    /* Risk badge colors */
    $riskLevel   = $risk?->risk_level ?? 'N/A';
    $riskBadgeCls = match($riskLevel) {
        'Critical' => 'background:#fee2e2;color:#b91c1c;',
        'High'     => 'background:#fff7ed;color:#c2410c;',
        'Medium'   => 'background:#fffbeb;color:#b45309;',
        'Low'      => 'background:#f0fdf4;color:#166534;',
        default    => 'background:#f8fafc;color:#64748b;',
    };
    $riskScore = $risk?->total_score ?? null;

    /* Weather category */
    $wxCode = $weather?->weather_code ?? 0;
    $wxRisk = $weather?->storm_risk ?? 0;
    $wxBannerCls = 'fog';
    if ($weather) {
        if ($wxRisk >= 60 || in_array($wxCode, [95,96,99])) $wxBannerCls = 'storm';
        elseif ($wxRisk >= 25 || in_array($wxCode, [61,63,65,80,81,82])) $wxBannerCls = 'rain';
        elseif (in_array($wxCode, [71,73,75,77,85,86]))  $wxBannerCls = 'snow';
        elseif (in_array($wxCode, [1,2,3,45,48]))        $wxBannerCls = 'cloudy';
        elseif ($wxCode === 0)                            $wxBannerCls = 'clear';
    }
    $wxEmoji = match($wxBannerCls) {
        'clear'  => '☀️',
        'cloudy' => '⛅',
        'rain'   => '🌧️',
        'storm'  => '⛈️',
        'snow'   => '❄️',
        default  => '🌫️',
    };

    /* Exchange rate */
    $latestRate = $currency ? \App\Models\ExchangeRate::where('base_currency_id', $currency->id)->orderByDesc('recorded_at')->first() : null;

    /* Watchlist check */
    $inWatchlist = auth()->check() ? \App\Models\Watchlist::where('user_id', auth()->id())->where('country_id', $country->id)->exists() : false;

    /* Port status counts */
    $statusCounts = $ports->groupBy('status')->map->count();
?>

<div class="cd-page">

    
    <div class="mb-5 flex items-center justify-between relative z-10">
        <a href="<?php echo e(route('user.countries.index')); ?>"
           class="cd-btn cd-btn-outline text-sm">
            ← Back to Countries
        </a>
        <?php if(auth()->guard()->check()): ?>
            <form method="POST" action="<?php echo e(route('user.watchlist.toggle', $country->id)); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit"
                        class="cd-btn <?php echo e($inWatchlist ? 'cd-btn-danger' : 'cd-btn-success'); ?>">
                    <?php echo e($inWatchlist ? '★ Remove Watchlist' : '☆ Add to Watchlist'); ?>

                </button>
            </form>
        <?php endif; ?>
    </div>

    
    <div class="cd-hero mb-6">
        <div class="flex flex-wrap items-start justify-between gap-5">
            <div class="flex items-start gap-5">
                <?php if($country->flag_url): ?>
                    <img src="<?php echo e($country->flag_url); ?>" alt="<?php echo e($country->name); ?> flag"
                         class="h-16 w-auto rounded-lg shadow-md border border-slate-200 flex-shrink-0 object-cover">
                <?php endif; ?>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight leading-none">
                            <?php echo e($country->name); ?>

                        </h1>
                        <span class="cd-badge" style="background:#f1f5f9;color:#64748b;">
                            <?php echo e($country->iso2); ?> / <?php echo e($country->iso3); ?>

                        </span>
                        <?php if($risk): ?>
                            <span class="cd-badge" style="<?php echo e($riskBadgeCls); ?>">
                                <?php echo e($riskLevel); ?> Risk
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-500 mt-2">
                        <?php if($country->region): ?>
                            <span class="flex items-center gap-1">🌍 <?php echo e($country->region); ?><?php echo e($country->subregion ? ' · ' . $country->subregion : ''); ?></span>
                        <?php endif; ?>
                        <?php if($country->capital): ?>
                            <span class="flex items-center gap-1">🏛️ <?php echo e($country->capital); ?></span>
                        <?php endif; ?>
                        <?php if($population !== 'N/A'): ?>
                            <span class="flex items-center gap-1">👥 <?php echo e($population); ?></span>
                        <?php endif; ?>
                        <?php if($country->timezone): ?>
                            <span class="flex items-center gap-1">🕐 <?php echo e($country->timezone); ?></span>
                        <?php endif; ?>
                        <?php if($currency): ?>
                            <span class="flex items-center gap-1">💱 <?php echo e($currency->code); ?><?php echo e($currency->symbol ? ' (' . $currency->symbol . ')' : ''); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if($riskScore !== null): ?>
                <div class="text-right flex-shrink-0">
                    <div class="text-5xl font-extrabold tracking-tight leading-none <?php echo e($riskScore > 60 ? 'text-red-500' : ($riskScore > 30 ? 'text-amber-500' : 'text-emerald-500')); ?>">
                        <?php echo e(number_format($riskScore, 1)); ?>

                    </div>
                    <div class="text-xs text-slate-500 font-semibold uppercase tracking-widest mt-1">Risk Score</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3 mb-5">

        
        <div class="cd-card" id="weather">
            <div class="cd-card-header">
                <span class="text-xl">🌤</span>
                <span class="cd-card-title">Current Weather</span>
                <?php if($weather): ?>
                    <span class="ml-auto text-xs text-slate-400"><?php echo e($weather->recorded_at?->diffForHumans()); ?></span>
                <?php endif; ?>
            </div>
            <div class="cd-card-body">
                <?php if($weather): ?>
                    
                    <div class="wx-banner <?php echo e($wxBannerCls); ?> mb-4">
                        <div class="text-5xl leading-none drop-shadow"><?php echo e($wxEmoji); ?></div>
                        <div>
                            <p class="font-bold text-slate-800 text-lg leading-tight"><?php echo e($weather->weather_status); ?></p>
                            <p class="text-sm text-slate-500 mt-0.5"><?php echo e($weather->city); ?></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="cd-stat-cell">
                            <div class="cd-stat-label">🌡 Temperature</div>
                            <div class="cd-stat-value"><?php echo e(number_format($weather->temperature, 1)); ?>°C</div>
                        </div>
                        <div class="cd-stat-cell">
                            <div class="cd-stat-label">💧 Humidity</div>
                            <div class="cd-stat-value"><?php echo e(number_format($weather->humidity, 0)); ?>%</div>
                        </div>
                        <div class="cd-stat-cell">
                            <div class="cd-stat-label">🌬 Wind Speed</div>
                            <div class="cd-stat-value"><?php echo e(number_format($weather->wind_speed, 1)); ?> km/h</div>
                        </div>
                        <div class="cd-stat-cell">
                            <div class="cd-stat-label">🌧 Rainfall</div>
                            <div class="cd-stat-value"><?php echo e(number_format($weather->rainfall, 1)); ?> mm</div>
                        </div>
                        <div class="cd-stat-cell">
                            <div class="cd-stat-label">⬇ Pressure</div>
                            <div class="cd-stat-value <?php echo e(!$weather->pressure ? 'na' : ''); ?>">
                                <?php echo e($weather->pressure ? $weather->pressure . ' hPa' : 'N/A'); ?>

                            </div>
                        </div>
                        <div class="cd-stat-cell">
                            <div class="cd-stat-label">⚡ Storm Risk</div>
                            <div class="cd-stat-value <?php echo e($wxRisk >= 60 ? 'text-red-500' : ($wxRisk >= 25 ? 'text-amber-500' : 'text-emerald-500')); ?>">
                                <?php echo e($wxRisk); ?>%
                            </div>
                        </div>
                    </div>

                    
                    <div class="mt-4">
                        <div class="flex justify-between text-xs text-slate-500 mb-1">
                            <span>Storm Probability</span><span><?php echo e($wxRisk); ?>%</span>
                        </div>
                        <div class="cd-bar-track">
                            <div class="cd-bar-fill <?php echo e($wxRisk >= 60 ? 'bg-red-400' : ($wxRisk >= 25 ? 'bg-amber-400' : 'bg-emerald-400')); ?>"
                                 style="width:<?php echo e(min(100,$wxRisk)); ?>%"></div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-6 text-slate-400">
                        <div class="text-4xl mb-2">🌤️</div>
                        <p class="text-sm">No weather data available.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="cd-card" id="economy">
            <div class="cd-card-header">
                <span class="text-xl">💼</span>
                <span class="cd-card-title">Economy</span>
                <?php if($economy): ?>
                    <span class="ml-auto text-xs text-slate-400"><?php echo e($economy->year); ?></span>
                <?php endif; ?>
            </div>
            <div class="cd-card-body">
                <?php if($economy): ?>
                    <div class="grid grid-cols-1 gap-3">
                        <div class="cd-econ-metric">
                            <div class="cd-econ-icon">💰</div>
                            <div class="cd-econ-label">GDP (USD)</div>
                            <div class="cd-econ-value">
                                $<?php echo e($economy->gdp ? number_format($economy->gdp / 1e9, 1) . 'B' : 'N/A'); ?>

                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="cd-econ-metric">
                                <div class="cd-econ-icon">💵</div>
                                <div class="cd-econ-label">Per Capita</div>
                                <div class="cd-econ-value" style="font-size:15px">
                                    $<?php echo e($economy->gdp_per_capita ? number_format($economy->gdp_per_capita) : 'N/A'); ?>

                                </div>
                            </div>
                            <div class="cd-econ-metric">
                                <div class="cd-econ-icon">📈</div>
                                <div class="cd-econ-label">Growth</div>
                                <div class="cd-econ-value" style="font-size:15px;color:<?php echo e(($economy->economic_growth ?? 0) < 0 ? '#dc2626' : '#16a34a'); ?>">
                                    <?php echo e($economy->economic_growth !== null ? ($economy->economic_growth >= 0 ? '+' : '') . number_format($economy->economic_growth, 1) . '%' : 'N/A'); ?>

                                </div>
                            </div>
                            <div class="cd-econ-metric">
                                <div class="cd-econ-icon">📉</div>
                                <div class="cd-econ-label">Inflation</div>
                                <div class="cd-econ-value" style="font-size:15px;color:<?php echo e(($economy->inflation ?? 0) > 5 ? '#dc2626' : '#1e293b'); ?>">
                                    <?php echo e($economy->inflation !== null ? number_format($economy->inflation, 1) . '%' : 'N/A'); ?>

                                </div>
                            </div>
                            <div class="cd-econ-metric">
                                <div class="cd-econ-icon">👥</div>
                                <div class="cd-econ-label">Unemployment</div>
                                <div class="cd-econ-value" style="font-size:15px">
                                    <?php echo e($economy->unemployment !== null ? number_format($economy->unemployment, 1) . '%' : 'N/A'); ?>

                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <?php if($currency): ?>
                        <div class="mt-4 border-t border-slate-100 pt-4">
                            <div class="cd-section-label">Currency</div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-bold text-slate-800"><?php echo e($currency->name); ?></p>
                                    <p class="text-xs text-slate-500"><?php echo e($currency->code); ?><?php echo e($currency->symbol ? ' · ' . $currency->symbol : ''); ?></p>
                                </div>
                                <?php if($latestRate): ?>
                                    <div class="text-right">
                                        <p class="font-bold text-emerald-600"><?php echo e(number_format($latestRate->exchange_rate, 4)); ?></p>
                                        <p class="text-xs text-slate-500">vs USD
                                            <?php if($latestRate->change_percentage !== null): ?>
                                                <span class="<?php echo e($latestRate->change_percentage >= 0 ? 'text-emerald-500' : 'text-red-500'); ?>">
                                                    (<?php echo e($latestRate->change_percentage >= 0 ? '+' : ''); ?><?php echo e(number_format($latestRate->change_percentage, 2)); ?>%)
                                                </span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="text-center py-6 text-slate-400">
                        <div class="text-4xl mb-2">💼</div>
                        <p class="text-sm">No economy data available.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="cd-card" id="risk">
            <div class="cd-card-header">
                <span class="text-xl">⚠️</span>
                <span class="cd-card-title">Risk Score</span>
                <?php if($risk): ?>
                    <span class="ml-auto cd-badge" style="<?php echo e($riskBadgeCls); ?>"><?php echo e($riskLevel); ?></span>
                <?php endif; ?>
            </div>
            <div class="cd-card-body">
                <?php if($risk): ?>
                    
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <div class="text-6xl font-extrabold tracking-tighter leading-none <?php echo e($riskScore > 60 ? 'text-red-500' : ($riskScore > 30 ? 'text-amber-500' : 'text-emerald-500')); ?>">
                                <?php echo e(number_format($riskScore, 1)); ?>

                            </div>
                            <div class="text-xs text-slate-500 font-semibold uppercase tracking-widest mt-1">/ 100 Total Risk</div>
                        </div>
                        <div class="text-right">
                            <div class="w-20 h-20 rounded-full flex items-center justify-center border-4 <?php echo e($riskScore > 60 ? 'border-red-200' : ($riskScore > 30 ? 'border-amber-200' : 'border-emerald-200')); ?>">
                                <span class="text-3xl"><?php echo e($riskScore > 60 ? '🔴' : ($riskScore > 30 ? '🟡' : '🟢')); ?></span>
                            </div>
                        </div>
                    </div>

                    
                    <div class="flex flex-col gap-3">
                        <?php $__currentLoopData = [
                            ['🌩', 'Weather',   $risk->weather_score,   'bg-blue-400'],
                            ['💼', 'Economy',   $risk->economy_score,   'bg-amber-400'],
                            ['📉', 'Inflation', $risk->inflation_score, 'bg-orange-400'],
                            ['💱', 'Currency',  $risk->currency_score,  'bg-emerald-400'],
                            ['🗳', 'Political', $risk->political_score, 'bg-purple-400'],
                            ['⚓', 'Port',      $risk->port_score,      'bg-sky-400'],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $val, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="text-slate-600 font-medium"><?php echo e($icon); ?> <?php echo e($label); ?></span>
                                    <span class="font-bold text-slate-700"><?php echo e($val !== null ? number_format($val, 1) : '—'); ?></span>
                                </div>
                                <div class="cd-bar-track">
                                    <div class="cd-bar-fill <?php echo e($color); ?>" style="width:<?php echo e(min(100,$val??0)); ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php if($risk->recommendation): ?>
                        <div class="mt-4 pt-4 border-t border-slate-100 text-xs text-slate-500 leading-relaxed bg-slate-50 rounded-xl p-3">
                            💡 <?php echo e($risk->recommendation); ?>

                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="text-center py-6 text-slate-400">
                        <div class="text-4xl mb-2">⚠️</div>
                        <p class="text-sm">No risk score calculated yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    
    <div class="cd-card mb-5">
        <div class="cd-card-header">
            <span class="text-xl">📊</span>
            <span class="cd-card-title">Country Overview</span>
        </div>
        <div class="cd-card-body">
            <div class="grid grid-cols-1 gap-0 sm:grid-cols-2 lg:grid-cols-4">
                <?php
                    $overviewItems = [
                        ['🏙️', '#fef9c3', 'Capital',        $country->capital ?? 'N/A'],
                        ['👥', '#dcfce7', 'Population',     $population],
                        ['🗺️', '#e0f2fe', 'Area',           $country->area ? number_format($country->area) . ' km²' : 'N/A'],
                        ['🕐', '#f3e8ff', 'Timezone',       $country->timezone ?? 'N/A'],
                        ['🌍', '#fff7ed', 'Region',         $country->region ?? 'N/A'],
                        ['🏳️', '#f0fdf4', 'Sub-Region',     $country->subregion ?? 'N/A'],
                        ['📞', '#fef2f2', 'Calling Code',   $country->phone_code ? '+' . $country->phone_code : 'N/A'],
                        ['🌐', '#fafafa', 'ISO Code',       $country->iso2 . ' / ' . $country->iso3],
                    ];
                ?>
                <?php $__currentLoopData = $overviewItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $iconBg, $label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="cd-overview-item px-4">
                        <div class="cd-overview-icon" style="background:<?php echo e($iconBg); ?>"><?php echo e($icon); ?></div>
                        <div>
                            <div class="cd-overview-label"><?php echo e($label); ?></div>
                            <div class="cd-overview-val"><?php echo e($value); ?></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    
    <div class="cd-card mb-5" id="ports">
        <div class="cd-card-header">
            <span class="text-xl">⚓</span>
            <span class="cd-card-title">Ports</span>
            <span class="ml-1 text-sm text-slate-500 font-normal">(<?php echo e($ports->count()); ?>)</span>
            <?php if($ports->count() > 0): ?>
                <a href="<?php echo e(route('public.ports.index')); ?>?country=<?php echo e(urlencode($country->name)); ?>"
                   class="ml-auto cd-btn cd-btn-outline text-xs" style="padding:5px 12px">
                    🗺️ View on Map
                </a>
            <?php endif; ?>
        </div>

        <?php if($ports->isEmpty()): ?>
            <div class="cd-card-body text-center py-10 text-slate-400">
                <div class="text-4xl mb-2">⚓</div>
                <p class="text-sm">No ports recorded for this country.</p>
            </div>
        <?php else: ?>
            
            <div class="grid grid-cols-2 gap-3 px-6 py-4 border-b border-slate-100 sm:grid-cols-4">
                <?php $__currentLoopData = ['Open' => ['text-emerald-600','bg-emerald-50'], 'Limited' => ['text-amber-600','bg-amber-50'], 'Congested' => ['text-orange-600','bg-orange-50'], 'Closed' => ['text-red-600','bg-red-50']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st => [$cls, $bg]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-xl p-3 text-center" style="background:<?php echo e(str_replace('bg-','#',str_replace(['-50','-100'],['',' '],$bg))); ?>">
                        <p class="text-2xl font-extrabold <?php echo e($cls); ?>"><?php echo e($statusCounts[$st] ?? 0); ?></p>
                        <p class="text-xs text-slate-500 font-semibold mt-0.5"><?php echo e($st); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <?php if($ports->count() > 10): ?>
                <div class="px-6 py-3 border-b border-slate-100">
                    <input id="port-filter" type="text" placeholder="🔍 Filter ports by name…"
                           class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-100">
                </div>
            <?php endif; ?>

            
            <div class="overflow-x-auto">
                <table class="cd-port-table" id="ports-table">
                    <thead>
                        <tr>
                            <th>Port Name</th>
                            <th>Code</th>
                            <th>City</th>
                            <th style="text-align:center">Status</th>
                            <th style="text-align:right">Coordinates</th>
                        </tr>
                    </thead>
                    <tbody id="ports-tbody">
                        <?php $__currentLoopData = $ports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $port): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="port-row" data-name="<?php echo e(strtolower($port->port_name)); ?>">
                                <td class="font-semibold text-slate-800"><?php echo e($port->port_name); ?></td>
                                <td class="font-mono text-xs text-amber-600 font-bold"><?php echo e($port->port_code); ?></td>
                                <td class="text-slate-500"><?php echo e($port->city ?: '—'); ?></td>
                                <td style="text-align:center">
                                    <?php
                                        $stColor = match($port->status) {
                                            'Open'      => 'background:#f0fdf4;color:#166534;',
                                            'Limited'   => 'background:#fffbeb;color:#92400e;',
                                            'Congested' => 'background:#fff7ed;color:#c2410c;',
                                            'Closed'    => 'background:#fef2f2;color:#991b1b;',
                                            default     => 'background:#f8fafc;color:#64748b;',
                                        };
                                    ?>
                                    <span class="cd-badge" style="<?php echo e($stColor); ?>"><?php echo e($port->status); ?></span>
                                </td>
                                <td style="text-align:right;font-family:monospace;font-size:11px;color:#94a3b8">
                                    <?php if($port->latitude !== null && $port->longitude !== null): ?>
                                        <a href="https://www.openstreetmap.org/?mlat=<?php echo e($port->latitude); ?>&mlon=<?php echo e($port->longitude); ?>&zoom=12"
                                           target="_blank" rel="noopener noreferrer"
                                           class="text-sky-500 hover:text-sky-700 transition-colors">
                                            <?php echo e(number_format($port->latitude, 4)); ?>, <?php echo e(number_format($port->longitude, 4)); ?>

                                        </a>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Port filter
    var filterInput = document.getElementById('port-filter');
    if (filterInput) {
        filterInput.addEventListener('input', function () {
            var q = this.value.trim().toLowerCase();
            document.querySelectorAll('.port-row').forEach(function (row) {
                row.style.display = (q === '' || row.dataset.name.includes(q)) ? '' : 'none';
            });
        });
    }

    // Animate risk bars on load
    document.querySelectorAll('.cd-bar-fill').forEach(function(bar) {
        var w = bar.style.width;
        bar.style.width = '0%';
        setTimeout(function() { bar.style.width = w; }, 200);
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/user/countries/show.blade.php ENDPATH**/ ?>