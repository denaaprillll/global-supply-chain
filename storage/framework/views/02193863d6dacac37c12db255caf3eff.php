<?php $__env->startSection('title', 'Dashboard — Global Supply Chain Intelligence'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="<?php echo e(asset('css/public-dashboard.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/risk-map-panel.css')); ?>">
<style>
    /* Risk Map Panel System - Weather-style layout */
    .risk-map-panel-wrapper {
        display: flex;
        gap: 0;
        align-items: stretch;
        width: 100%;
        min-height: 700px;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #EDE5C8;
        box-shadow: 0 2px 18px rgba(212,160,23,0.07);
        background: #fff;
        position: relative;
    }

    /* Risk Panel - starts hidden (width 0), slides in from left */
    .risk-side-panel {
        flex: 0 0 0px;
        width: 0;
        min-width: 0;
        overflow: hidden;
        transition: flex-basis 300ms cubic-bezier(0.4,0,0.2,1),
                    width 300ms cubic-bezier(0.4,0,0.2,1);
        background: #fff;
        border-right: 0px solid #EDE5C8;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .risk-side-panel.open {
        flex: 0 0 380px;
        width: 380px;
        border-right-width: 1px;
    }

    /* Panel inner - always 380px wide inside overflow:hidden wrapper */
    .risk-side-panel-inner {
        width: 380px;
        height: 100%;
        display: flex;
        flex-direction: column;
        opacity: 0;
        transform: translateX(-20px);
        transition: opacity 200ms ease 100ms, transform 200ms ease 100ms;
    }

    .risk-side-panel.open .risk-side-panel-inner {
        opacity: 1;
        transform: translateX(0);
    }

    /* Map section — shrinks when panel opens */
    .risk-map-section {
        flex: 1 1 auto;
        min-width: 0;
        transition: flex-basis 300ms cubic-bezier(0.4,0,0.2,1);
        position: relative;
    }

    #riskMap {
        height: 700px;
        width: 100%;
        border-radius: 0;
        z-index: 1;
    }

    /* Panel Header */
    .rsp-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, rgba(254,243,199,0.7), #fff);
        border-bottom: 1px solid #EDE5C8;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }

    .rsp-flag {
        width: 48px;
        height: 32px;
        border-radius: 6px;
        object-fit: cover;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .rsp-country-info {
        flex: 1;
        min-width: 0;
    }

    .rsp-country-name {
        font-size: 18px;
        font-weight: 800;
        color: #1A1A2E;
        margin-bottom: 2px;
    }

    .rsp-country-region {
        font-size: 13px;
        color: #6B7280;
    }

    .rsp-close {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: none;
        border: 1px solid #E5DCC8;
        color: #9CA3AF;
        font-size: 16px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.15s;
    }
    
    .rsp-close:hover {
        background: #FEF2F2;
        border-color: #FCA5A5;
        color: #DC2626;
    }

    /* Risk Score Display */
    .rsp-risk-score {
        padding: 24px;
        text-align: center;
        background: linear-gradient(135deg, #F8FAFC, #F1F5F9);
        border-bottom: 1px solid #E2E8F0;
    }

    .risk-score-value {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 8px;
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .risk-score-level {
        font-size: 16px;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 20px;
        display: inline-block;
    }

    .risk-level-low {
        background: #DCFCE7;
        color: #166534;
    }

    .risk-level-medium {
        background: #FEF3C7;
        color: #92400E;
    }

    .risk-level-high {
        background: #FEE2E2;
        color: #991B1B;
    }

    /* Panel Body */
    .rsp-body {
        flex: 1;
        overflow-y: auto;
        padding: 20px 24px;
        background: #FAFAF8;
    }

    .rsp-body::-webkit-scrollbar {
        width: 5px;
    }

    .rsp-body::-webkit-scrollbar-track {
        background: transparent;
    }

    .rsp-body::-webkit-scrollbar-thumb {
        background: rgba(212,160,23,0.2);
        border-radius: 4px;
    }

    /* Risk Breakdown */
    .risk-breakdown {
        margin-bottom: 24px;
    }

    .breakdown-title {
        font-size: 16px;
        font-weight: 700;
        color: #1A1A2E;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .breakdown-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: #fff;
        border: 1px solid #EDE5C8;
        border-radius: 12px;
        margin-bottom: 8px;
        transition: all 0.2s;
    }

    .breakdown-item:hover {
        border-color: #F59E0B;
        box-shadow: 0 2px 8px rgba(245,158,11,0.1);
    }

    .breakdown-label {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    .breakdown-value {
        font-size: 16px;
        font-weight: 700;
        color: #1A1A2E;
    }

    .breakdown-bar {
        width: 60px;
        height: 6px;
        background: #E5E7EB;
        border-radius: 3px;
        overflow: hidden;
        margin-left: 12px;
    }

    .breakdown-fill {
        height: 100%;
        transition: width 0.3s ease;
        border-radius: 3px;
    }

    /* Total Risk Item */
    .breakdown-total {
        background: linear-gradient(135deg, #FEF3C7, #FDE68A);
        border-color: #F59E0B;
        box-shadow: 0 4px 12px rgba(245,158,11,0.2);
    }

    /* Action Buttons */
    .rsp-actions {
        padding: 20px 24px;
        border-top: 1px solid #E2E8F0;
        background: #fff;
    }

    .rsp-btn {
        width: 100%;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .rsp-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .rsp-btn-primary {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #fff;
    }

    .rsp-btn-primary:hover {
        background: linear-gradient(135deg, #D97706, #B45309);
    }

    /* Placeholder */
    .rsp-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        text-align: center;
        color: #9CA3AF;
        padding: 2rem 1rem;
    }

    .rsp-placeholder-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    /* Legend adjustments */
    .legend {
        background: rgba(15, 23, 42, 0.95);
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #334155;
        color: #e2e8f0;
        font-size: 12px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 4px;
    }

    .legend-color {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.3);
    }

    /* Responsive Design - Tablet (768px - 1024px) */
    @media (max-width: 1024px) and (min-width: 769px) {
        .risk-side-panel.open {
            flex: 0 0 320px;
            width: 320px;
        }
        .risk-side-panel-inner {
            width: 320px;
        }
        #riskMap {
            height: 600px;
        }
        .risk-map-panel-wrapper {
            min-height: 600px;
        }
        .rsp-header {
            padding: 16px 20px;
        }
        .rsp-body {
            padding: 16px 20px;
        }
        .rsp-actions {
            padding: 16px 20px;
        }
    }

    /* Responsive Design - Mobile (max-width: 768px) */
    @media (max-width: 768px) {
        .risk-map-panel-wrapper {
            flex-direction: column;
            border-radius: 14px;
            min-height: auto;
        }
        
        #riskMap {
            height: 400px;
        }
        
        /* Mobile: Panel becomes bottom sheet */
        .risk-side-panel {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            top: auto;
            flex: unset !important;
            width: 100% !important;
            height: 0;
            max-height: 0;
            overflow: hidden;
            border-right: none;
            border-top: 1px solid #EDE5C8;
            border-radius: 24px 24px 0 0;
            transition: height 300ms cubic-bezier(0.4,0,0.2,1),
                        max-height 300ms cubic-bezier(0.4,0,0.2,1);
            background: #fff;
            box-shadow: 0 -4px 24px rgba(0,0,0,0.1);
            z-index: 999;
        }
        
        .risk-side-panel.open {
            height: 70vh;
            max-height: 70vh;
            flex: unset !important;
        }
        
        .risk-side-panel-inner {
            width: 100%;
            height: 100%;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 200ms ease 100ms, transform 200ms ease 100ms;
        }
        
        .risk-side-panel.open .risk-side-panel-inner {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Scrollable content in mobile */
        .rsp-body {
            padding: 16px 20px;
            max-height: calc(70vh - 180px);
        }
        
        .rsp-header {
            padding: 16px 20px;
            border-radius: 24px 24px 0 0;
        }
        
        .rsp-actions {
            padding: 12px 20px 20px 20px;
        }
        
        .rsp-btn {
            padding: 10px 16px;
            font-size: 13px;
        }
    }

    /* Small Mobile (max-width: 480px) */
    @media (max-width: 480px) {
        #riskMap {
            height: 350px;
        }
        
        .risk-side-panel.open {
            height: 75vh;
            max-height: 75vh;
        }
        
        .rsp-header {
            padding: 12px 16px;
        }
        
        .rsp-country-name {
            font-size: 16px;
        }
        
        .rsp-country-region {
            font-size: 12px;
        }
        
        .rsp-close {
            width: 28px;
            height: 28px;
            font-size: 14px;
        }
        
        .rsp-flag {
            width: 40px;
            height: 27px;
        }
        
        .risk-score-value {
            font-size: 36px;
        }
        
        .rsp-body {
            padding: 12px 16px;
        }
        
        .breakdown-title {
            font-size: 14px;
            margin-bottom: 12px;
        }
        
        .breakdown-item {
            padding: 10px 12px;
            font-size: 13px;
            margin-bottom: 6px;
        }
        
        .breakdown-label {
            font-size: 12px;
        }
        
        .breakdown-value {
            font-size: 14px;
        }
    }
</style>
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
            Peta Risiko Rantai Pasok
            <span class="text-amber-600">Global</span>
        </h1>
        <p class="mt-2 text-slate-600">
            Visualisasi kondisi risiko rantai pasok global berdasarkan data real-time
        </p>
    </div>

    
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <?php $__currentLoopData = [
            ['Total Negara',  $stats['countries'], '🌍', 'border-amber-200'],
            ['Total Pelabuhan', $stats['ports'], '⚓', 'border-blue-200'],
            ['API Aktif', 7, '🔗', 'border-emerald-200'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $icon, $border]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="stat-card-glass <?php echo e($border); ?> group">
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-2xl leading-none"><?php echo e($icon); ?></span>
                </div>
                <p class="text-3xl font-bold text-slate-800"><?php echo e(number_format($value)); ?></p>
                <p class="mt-1 text-sm text-slate-600"><?php echo e($label); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-4">

        
        <div class="xl:col-span-3">
            <div class="map-container-wrapper">
                <div class="border-b border-slate-200 px-5 py-4 bg-gradient-to-r from-amber-50 to-transparent">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="font-semibold text-slate-800">🗺️ Peta Risiko Global</h2>
                            <p class="text-xs text-slate-600 mt-1">Klik marker untuk membuka panel detail</p>
                        </div>
                        <div class="text-xs text-slate-600">
                            <span class="font-medium">Legenda:</span>
                            <span class="ml-2">🟢 Rendah</span>
                            <span class="ml-2">🟡 Sedang</span>
                            <span class="ml-2">🔴 Tinggi</span>
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    
                    <div style="margin-bottom: 16px; display: flex; gap: 12px; align-items: center;">
                        <div style="flex: 1; position: relative;">
                            <input type="text" 
                                   id="riskMapSearch" 
                                   placeholder="Search country or port..." 
                                   style="width: 100%; padding: 12px 16px; border: 1px solid #EDE5C8; border-radius: 10px; font-size: 14px; background: #FAFAF8; transition: all 0.2s;">
                            <div id="riskMapSearchResults" style="position: absolute; top: 100%; left: 0; right: 0; background: #fff; border: 1px solid #EDE5C8; border-top: none; border-radius: 0 0 10px 10px; max-height: 200px; overflow-y: auto; display: none; z-index: 1000; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                            </div>
                        </div>
                        <button id="riskMapClearSearch" style="padding: 10px 16px; border: 1px solid #E5DCC8; background: none; border-radius: 8px; cursor: pointer; color: #9CA3AF; font-size: 14px; display: none; transition: all 0.2s;">✕ Clear</button>
                    </div>

                    
                    <div class="risk-map-panel-wrapper">
                        
                        <div class="risk-side-panel" id="riskSidePanel">
                            <div class="risk-side-panel-inner">
                                
                                <div class="rsp-header">
                                    <img src="" alt="" class="rsp-flag" id="rspFlag" style="display: none;">
                                    <div class="rsp-country-info">
                                        <div class="rsp-country-name" id="rspCountryName">Country Name</div>
                                        <div class="rsp-country-region" id="rspCountryRegion">Region</div>
                                    </div>
                                    <button class="rsp-close" id="rspClose">&times;</button>
                                </div>

                                
                                <div class="rsp-risk-score">
                                    <div class="risk-score-value" id="rspRiskValue">0</div>
                                    <div class="risk-score-level" id="rspRiskLevel">Risk Level</div>
                                </div>

                                
                                <div class="rsp-body">
                                    
                                    <div class="risk-breakdown">
                                        <div class="breakdown-title">⚓ Port Information</div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Port Name</div>
                                            </div>
                                            <div style="display: flex; align-items: center;">
                                                <span class="breakdown-value" id="portName">--</span>
                                            </div>
                                        </div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Country</div>
                                            </div>
                                            <div class="breakdown-value" id="portCountry">--</div>
                                        </div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Status</div>
                                            </div>
                                            <div class="breakdown-value" id="portStatus">--</div>
                                        </div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Congestion</div>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <span class="breakdown-value" id="portCongestion">--%</span>
                                                <div class="breakdown-bar">
                                                    <div class="breakdown-fill" id="portCongestionBar" style="width: 0%; background: #F59E0B;"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Coordinates</div>
                                            </div>
                                            <div class="breakdown-value" style="font-size: 12px;" id="portCoords">--</div>
                                        </div>
                                    </div>

                                    
                                    <div class="risk-breakdown">
                                        <div class="breakdown-title">🌤️ Current Weather</div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Temperature</div>
                                            </div>
                                            <div class="breakdown-value" id="weatherTemp">--°C</div>
                                        </div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Condition</div>
                                            </div>
                                            <div class="breakdown-value" id="weatherCondition">--</div>
                                        </div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Humidity</div>
                                            </div>
                                            <div class="breakdown-value" id="weatherHumidity">--%</div>
                                        </div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Wind Speed</div>
                                            </div>
                                            <div class="breakdown-value" id="weatherWind">-- km/h</div>
                                        </div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Rainfall</div>
                                            </div>
                                            <div class="breakdown-value" id="weatherRain">-- mm</div>
                                        </div>
                                        <div class="breakdown-item">
                                            <div>
                                                <div class="breakdown-label">Pressure</div>
                                            </div>
                                            <div class="breakdown-value" id="weatherPressure">-- hPa</div>
                                        </div>
                                    </div>

                                    
                                    <div class="risk-breakdown">
                                        <div class="breakdown-title">⚠️ Disaster Status</div>
                                        <div id="rspDisasterItems" style="display: flex; flex-direction: column; gap: 8px;">
                                            <div style="text-align: center; padding: 16px; color: #9CA3AF; font-size: 14px;">
                                                Loading disaster indicators...
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="risk-breakdown">
                                        <div class="breakdown-title">📊 Risk Score Breakdown</div>
                                        <div id="rspBreakdownItems">
                                            <!-- Breakdown items will be populated by JavaScript -->
                                        </div>
                                    </div>

                                    
                                    <div class="risk-breakdown">
                                        <div class="breakdown-title">💼 Operational Impact</div>
                                        <div style="background: linear-gradient(135deg, #FEF3C7, #FDE68A); border: 1px solid #F59E0B; border-radius: 12px; padding: 16px;">
                                            <p id="rspImpactSummary" style="font-size: 14px; color: #92400E; line-height: 1.6;">
                                                Loading impact assessment...
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                
                                <div class="rsp-actions">
                                    <a href="#" class="rsp-btn rsp-btn-primary" id="rspViewCountry" style="margin-bottom: 12px;">
                                        <span>📋</span>
                                        View Country Detail
                                    </a>
                                    <a href="#" class="rsp-btn rsp-btn-primary" id="rspViewPort" style="background: linear-gradient(135deg, #3B82F6, #1D4ED8); margin-bottom: 12px;">
                                        <span>⚓</span>
                                        View Port Detail
                                    </a>
                                </div>
                            </div>
                        </div>

                        
                        <div class="risk-map-section">
                            <div id="riskMap"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="xl:col-span-1">
            <div class="top10-container-wrapper">
                <div class="border-b border-slate-200 px-5 py-4 bg-gradient-to-r from-red-50 to-transparent">
                    <h2 class="font-semibold text-slate-800">🔴 10 Negara Risiko Tertinggi</h2>
                    <p class="text-xs text-slate-600 mt-1">Berdasarkan agregasi data real-time</p>
                </div>
                <div class="divide-y divide-slate-200 max-h-[600px] overflow-y-auto">
                    <?php $__empty_1 = true; $__currentLoopData = $topRisk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between px-5 py-3 hover:bg-amber-50/50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="text-slate-500 font-bold text-sm w-6"><?php echo e($index + 1); ?></span>
                                <?php if($r->country?->flag_url): ?>
                                    <img src="<?php echo e($r->country->flag_url); ?>" class="h-5 w-7 shrink-0 rounded-sm object-cover shadow-sm" alt="">
                                <?php endif; ?>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-slate-800"><?php echo e($r->country?->name ?? '—'); ?></p>
                                    <p class="text-xs text-slate-500"><?php echo e($r->country?->region ?? ''); ?></p>
                                </div>
                            </div>
                            <div class="ml-4 shrink-0 text-right flex items-center gap-3">
                                <div>
                                    <p class="text-sm font-bold
                                        <?php echo e($r->risk_level === 'Critical' ? 'text-red-600' :
                                          ($r->risk_level === 'High'     ? 'text-orange-600' :
                                          ($r->risk_level === 'Medium'   ? 'text-amber-600' : 'text-emerald-600'))); ?>">
                                        <?php echo e(number_format($r->total_score, 1)); ?>

                                    </p>
                                    <p class="text-xs text-slate-500"><?php echo e($r->risk_level); ?></p>
                                </div>
                                <?php if($r->country?->iso2): ?>
                                <a href="<?php echo e(route('user.countries.show', $r->country->iso2)); ?>" 
                                   class="inline-flex items-center px-2 py-1 text-xs font-medium text-amber-700 bg-amber-100 rounded hover:bg-amber-200 transition-colors">
                                    View
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="px-5 py-6 text-sm text-slate-500">Tidak ada data risiko.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
    const riskSidePanel = document.getElementById('riskSidePanel');
    const rspClose = document.getElementById('rspClose');
    const rskMapSection = document.querySelector('.risk-map-section');
    
    // Initialize map
    const map = L.map('riskMap').setView([20, 0], 2);

    // Add tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 18,
    }).addTo(map);

    // Top 10 country IDs (can interact)
    const top10CountryIds = <?php echo json_encode($top10CountryIds, 15, 512) ?>;

    // All countries with risk scores
    const countriesData = <?php echo json_encode($countriesData, 15, 512) ?>;
    
    // Store ports for marker click handling
    const portsMap = new Map();

    // Add markers
    countriesData.forEach(country => {
        const isTop10 = top10CountryIds.includes(country.country_id);
        
        // Determine color based on risk level
        let color = '#10B981'; // green (low)
        if (country.risk_score >= 70) {
            color = '#EF4444'; // red (high/critical)
        } else if (country.risk_score >= 40) {
            color = '#F59E0B'; // yellow (medium)
        }

        // Create attractive custom marker
        let markerSize = isTop10 ? 24 : 16;
        let borderSize = isTop10 ? 3 : 2;
        
        const marker = L.marker([country.lat, country.lng], {
            icon: L.divIcon({
                className: 'custom-risk-marker',
                html: `
                    <div style="
                        width: ${markerSize}px;
                        height: ${markerSize}px;
                        background: radial-gradient(circle, ${color}, ${color}cc);
                        border: ${borderSize}px solid white;
                        border-radius: 50%;
                        box-shadow: 0 3px 8px rgba(0,0,0,0.3), 0 0 0 ${isTop10 ? '3px' : '2px'} ${color}44;
                        cursor: pointer;
                        ${isTop10 ? 'animation: pulse-ring 2s ease-in-out infinite;' : ''}
                        position: relative;
                    " onmouseover="this.style.transform='scale(1.3)'" onmouseout="this.style.transform='scale(1)'">
                        ${isTop10 ? `<div style="
                            position: absolute;
                            top: -4px;
                            right: -4px;
                            width: 12px;
                            height: 12px;
                            background: #ff3333;
                            border: 1px solid white;
                            border-radius: 50%;
                            font-size: 8px;
                            color: white;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-weight: bold;
                        ">!</div>` : ''}
                    </div>
                    <style>
                        @keyframes pulse-ring {
                            0% {
                                box-shadow: 0 3px 8px rgba(0,0,0,0.3), 0 0 0 0 ${color}44;
                            }
                            50% {
                                box-shadow: 0 3px 8px rgba(0,0,0,0.3), 0 0 0 8px ${color}22;
                            }
                            100% {
                                box-shadow: 0 3px 8px rgba(0,0,0,0.3), 0 0 0 0 ${color}44;
                            }
                        }
                    </style>
                `,
                iconSize: [markerSize + 8, markerSize + 8],
                iconAnchor: [(markerSize + 8)/2, (markerSize + 8)/2]
            })
        }).addTo(map);

        // Handle port click - show detail panel
        marker.on('click', function() {
            // Show country risk data directly (no port required)
            loadCountryRisk(country);
        });

        // Tooltip on hover
        if (isTop10) {
            marker.bindTooltip(`<strong>${country.name}</strong><br>Risk: ${country.risk_score.toFixed(1)}`, {
                direction: 'top',
                offset: [0, -5]
            });
        }
    });

    // Load country risk data
    function loadCountryRisk(countryData) {
        // Open panel
        riskSidePanel.classList.add('open');
        
        // Set header info
        document.getElementById('rspCountryName').textContent = countryData.name;
        document.getElementById('rspCountryRegion').textContent = countryData.region || '';
        if (countryData.flag_url) {
            const flag = document.getElementById('rspFlag');
            flag.src = countryData.flag_url;
            flag.style.display = 'block';
        }
        
        // Get risk breakdown data from Blade data
        const riskBreakdown = <?php echo json_encode($riskBreakdownData, 15, 512) ?>;
        const disasterData = <?php echo json_encode($disasterData, 15, 512) ?>;
        const weatherData = <?php echo json_encode($weatherData, 15, 512) ?>;
        
        const breakdown = riskBreakdown[countryData.iso2] || {};
        const disaster = disasterData[countryData.country_id] || {};
        const weather = weatherData[countryData.country_id] || {};
        
        // Populate panel
        populatePanelFromCountryData(countryData, breakdown, disaster, weather);
    }

    // Populate panel from country data (Blade data)
    function populatePanelFromCountryData(countryData, breakdown, disaster, weather) {
        const totalScore = breakdown.total || 0;
        
        // Risk Score
        document.getElementById('rspRiskValue').textContent = Math.round(totalScore);
        const levelElement = document.getElementById('rspRiskLevel');
        levelElement.className = 'risk-score-level ' + getRiskLevelClass(totalScore);
        
        if (totalScore >= 70) {
            levelElement.textContent = 'High Risk';
        } else if (totalScore >= 40) {
            levelElement.textContent = 'Medium Risk';
        } else {
            levelElement.textContent = 'Low Risk';
        }

        // Weather Information
        document.getElementById('weatherTemp').textContent = weather.temperature ? `${Math.round(weather.temperature)}°C` : '--°C';
        document.getElementById('weatherCondition').textContent = weather.weather_status || '--';
        document.getElementById('weatherWind').textContent = weather.wind_speed ? `${Math.round(weather.wind_speed)} km/h` : '-- km/h';
        document.getElementById('weatherHumidity').textContent = weather.humidity ? `${weather.humidity}%` : '--%';
        document.getElementById('weatherRain').textContent = weather.rainfall ? `${weather.rainfall.toFixed(1)} mm` : '-- mm';
        document.getElementById('weatherPressure').textContent = weather.pressure ? `${Math.round(weather.pressure)} hPa` : '-- hPa';

        // Disaster Indicators
        const disasterContainer = document.getElementById('rspDisasterItems');
        let disasterHTML = '';
        
        if (disaster.magnitude) {
            const severity = disaster.magnitude >= 6 ? 'high' : 'medium';
            disasterHTML += `
                <div style="padding: 12px 16px; background: #fff; border: 1px solid #EDE5C8; border-radius: 12px; margin-bottom: 8px;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-weight: 600; color: #374151;">📍 Earthquake</span>
                        <span style="color: ${severity === 'high' ? '#EF4444' : '#F59E0B'}; font-weight: 700;">
                            Mag ${disaster.magnitude.toFixed(1)} ${disaster.tsunami ? '🌊' : ''}
                        </span>
                    </div>
                </div>
            `;
        }
        
        if (!disasterHTML) {
            disasterHTML = `
                <div style="text-align: center; padding: 16px; color: #10B981; font-size: 14px; font-weight: 600;">
                    ✓ No Active Disaster
                </div>
            `;
        }
        
        disasterContainer.innerHTML = disasterHTML;

        // Port Information (placeholder)
        document.getElementById('portName').textContent = countryData.name + ' (Region)';
        document.getElementById('portCountry').textContent = countryData.name;
        document.getElementById('portStatus').textContent = 'Active';
        document.getElementById('portCongestion').textContent = '--';
        document.getElementById('portCongestionBar').style.width = '0%';
        document.getElementById('portCoords').textContent = `${countryData.lat.toFixed(4)}°, ${countryData.lng.toFixed(4)}°`;

        // Risk Breakdown
        const breakdownContainer = document.getElementById('rspBreakdownItems');
        const colors = {
            weather: '#3B82F6',
            economy: '#10B981',
            inflation: '#F59E0B',
            currency: '#8B5CF6',
            port: '#EF4444'
        };
        
        breakdownContainer.innerHTML = `
            <div class="breakdown-item">
                <div>
                    <div class="breakdown-label">🌤️ Weather</div>
                </div>
                <div style="display: flex; align-items: center;">
                    <div class="breakdown-value">${Math.round(breakdown.weather || 0)}</div>
                    <div class="breakdown-bar">
                        <div class="breakdown-fill" style="width: ${Math.min((breakdown.weather || 0)/20*100, 100)}%; background: ${colors.weather};"></div>
                    </div>
                </div>
            </div>
            <div class="breakdown-item">
                <div>
                    <div class="breakdown-label">💰 Economy</div>
                </div>
                <div style="display: flex; align-items: center;">
                    <div class="breakdown-value">${Math.round(breakdown.economy || 0)}</div>
                    <div class="breakdown-bar">
                        <div class="breakdown-fill" style="width: ${Math.min((breakdown.economy || 0)/20*100, 100)}%; background: ${colors.economy};"></div>
                    </div>
                </div>
            </div>
            <div class="breakdown-item">
                <div>
                    <div class="breakdown-label">📈 Inflation</div>
                </div>
                <div style="display: flex; align-items: center;">
                    <div class="breakdown-value">${Math.round(breakdown.inflation || 0)}</div>
                    <div class="breakdown-bar">
                        <div class="breakdown-fill" style="width: ${Math.min((breakdown.inflation || 0)/20*100, 100)}%; background: ${colors.inflation};"></div>
                    </div>
                </div>
            </div>
            <div class="breakdown-item">
                <div>
                    <div class="breakdown-label">💱 Currency</div>
                </div>
                <div style="display: flex; align-items: center;">
                    <div class="breakdown-value">${Math.round(breakdown.currency || 0)}</div>
                    <div class="breakdown-bar">
                        <div class="breakdown-fill" style="width: ${Math.min((breakdown.currency || 0)/20*100, 100)}%; background: ${colors.currency};"></div>
                    </div>
                </div>
            </div>
            <div class="breakdown-item">
                <div>
                    <div class="breakdown-label">⚓ Port</div>
                </div>
                <div style="display: flex; align-items: center;">
                    <div class="breakdown-value">${Math.round(breakdown.port || 0)}</div>
                    <div class="breakdown-bar">
                        <div class="breakdown-fill" style="width: ${Math.min((breakdown.port || 0)/20*100, 100)}%; background: ${colors.port};"></div>
                    </div>
                </div>
            </div>
            <div class="breakdown-item breakdown-total">
                <div>
                    <div class="breakdown-label">🎯 Total Risk</div>
                </div>
                <div style="display: flex; align-items: center;">
                    <div class="breakdown-value">${Math.round(breakdown.total || 0)}</div>
                    <div class="breakdown-bar">
                        <div class="breakdown-fill" style="width: ${Math.min((breakdown.total || 0)/100*100, 100)}%; background: linear-gradient(135deg, #F59E0B, #D97706);"></div>
                    </div>
                </div>
            </div>
        `;

        // Impact Summary
        const impactText = getOperationalImpact(breakdown.total);
        document.getElementById('rspImpactSummary').textContent = impactText;
        
        // View Country Detail button
        const countryBtn = document.getElementById('rspViewCountry');
        countryBtn.href = `/user/countries/${countryData.iso2}`;
        countryBtn.textContent = `📋 View Country Detail`;
    }

    // Get operational impact text
    function getOperationalImpact(totalScore) {
        if (totalScore >= 70) {
            return "High operational risk detected. Potential congestion, shipping delays, and supply chain disruptions expected. Monitor closely.";
        } else if (totalScore >= 40) {
            return "Moderate disruption is expected. Minor shipping delays may occur. Port operations continue with caution.";
        } else {
            return "Low disruption expected. Normal operations proceeding. No significant operational issues detected.";
        }
    }

    // Helper function to get risk level class
    function getRiskLevelClass(score) {
        if (score >= 70) return 'risk-level-high';
        if (score >= 40) return 'risk-level-medium';
        return 'risk-level-low';
    }

    // Close panel button
    rspClose.addEventListener('click', function() {
        riskSidePanel.classList.remove('open');
        // Reset map size after panel closes
        setTimeout(() => {
            map.invalidateSize();
        }, 300);
    });

    // Close panel when clicking outside (optional)
    document.addEventListener('click', function(e) {
        if (riskSidePanel.classList.contains('open') && 
            !riskSidePanel.contains(e.target) && 
            !e.target.closest('.custom-risk-marker')) {
            // Don't close - user might be interacting with map
        }
    });

    // Add legend - Floating card style like Weather
    const legend = L.control({ position: 'bottomright' });
    legend.onAdd = function() {
        const div = L.DomUtil.create('div', 'legend');
        div.style.cssText = `
            background: rgba(255, 255, 255, 0.98);
            padding: 16px;
            border-radius: 12px;
            border: 1px solid #EDE5C8;
            color: #1A1A2E;
            font-size: 13px;
            font-weight: 500;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            min-width: 180px;
        `;
        div.innerHTML = `
            <div style="font-weight: 700; margin-bottom: 12px; color: #1A1A2E; font-size: 14px;">Tingkat Risiko</div>
            <div class="legend-item" style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                <div style="width: 14px; height: 14px; border-radius: 50%; background: #10B981; box-shadow: 0 0 0 1px rgba(16, 185, 129, 0.2);"></div>
                <span style="color: #374151;">Rendah (0-39)</span>
            </div>
            <div class="legend-item" style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                <div style="width: 14px; height: 14px; border-radius: 50%; background: #F59E0B; box-shadow: 0 0 0 1px rgba(245, 158, 11, 0.2);"></div>
                <span style="color: #374151;">Sedang (40-69)</span>
            </div>
            <div class="legend-item" style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 14px; height: 14px; border-radius: 50%; background: #EF4444; box-shadow: 0 0 0 1px rgba(239, 68, 68, 0.2);"></div>
                <span style="color: #374151;">Tinggi (70-100)</span>
            </div>
        `;
        return div;
    };
    legend.addTo(map);

    // Handle map resize when panel opens/closes
    const resizeObserver = new ResizeObserver(entries => {
        for (let entry of entries) {
            // Trigger map resize after transition
            setTimeout(() => {
                map.invalidateSize();
            }, 310); // 300ms transition + 10ms buffer
        }
    });

    const mapSection = document.querySelector('.risk-map-section');
    if (mapSection) {
        resizeObserver.observe(mapSection);
    }

    // ── SEARCH FUNCTIONALITY ──────────────────────────────────────────────
    const searchInput = document.getElementById('riskMapSearch');
    const searchResults = document.getElementById('riskMapSearchResults');
    const clearButton = document.getElementById('riskMapClearSearch');
    let searchTimeout;

    searchInput.addEventListener('input', function(e) {
        const query = e.target.value.trim().toLowerCase();
        
        clearTimeout(searchTimeout);
        clearButton.style.display = query ? 'block' : 'none';
        
        if (query.length < 2) {
            searchResults.style.display = 'none';
            return;
        }

        // Filter countries by name or region
        const matches = countriesData.filter(country => 
            country.name.toLowerCase().includes(query) ||
            (country.region && country.region.toLowerCase().includes(query))
        ).slice(0, 8); // Limit to 8 results

        if (matches.length === 0) {
            searchResults.innerHTML = `
                <div style="padding: 12px 16px; color: #9CA3AF; text-align: center; font-size: 14px;">
                    No results found
                </div>
            `;
            searchResults.style.display = 'block';
            return;
        }

        searchResults.innerHTML = matches.map((country, idx) => `
            <div class="search-result-item" data-index="${idx}" style="padding: 12px 16px; border-bottom: 1px solid #EDE5C8; cursor: pointer; display: flex; align-items: center; gap: 12px; transition: background 0.2s;" 
                 onmouseover="this.style.background='#F9F8F4'" 
                 onmouseout="this.style.background='#fff'"
                 onclick="handleSearchSelect('${country.iso2}', '${country.name}', ${country.lat}, ${country.lng})">
                <img src="${country.flag_url}" style="width: 24px; height: 16px; border-radius: 3px; object-fit: cover;" alt="">
                <div style="flex: 1;">
                    <div style="font-weight: 600; font-size: 14px; color: #1A1A2E;">${country.name}</div>
                    <div style="font-size: 12px; color: #9CA3AF;">${country.region || 'Unknown'}</div>
                </div>
                <div style="font-size: 12px; font-weight: 600; color: ${
                    country.risk_score >= 70 ? '#EF4444' : 
                    (country.risk_score >= 40 ? '#F59E0B' : '#10B981')
                };">
                    ${country.risk_score.toFixed(1)}
                </div>
            </div>
        `).join('');
        
        searchResults.style.display = 'block';
    });

    clearButton.addEventListener('click', function() {
        searchInput.value = '';
        searchResults.style.display = 'none';
        clearButton.style.display = 'none';
        searchInput.focus();
    });

    // Close search results when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('#riskMapSearch') && !e.target.closest('#riskMapSearchResults')) {
            searchResults.style.display = 'none';
        }
    });

    // Global function for search selection
    window.handleSearchSelect = function(iso2, name, lat, lng) {
        // Find country in data
        const country = countriesData.find(c => c.iso2 === iso2);
        if (country) {
            // Pan map to location
            map.setView([lat, lng], 6);
            
            // Load country risk data
            loadCountryRisk(country);
            
            // Close search
            searchInput.value = '';
            searchResults.style.display = 'none';
            clearButton.style.display = 'none';
        }
    };
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/user/dashboard/index.blade.php ENDPATH**/ ?>