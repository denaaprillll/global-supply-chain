<?php $__env->startSection('title', $port->port_name . ' — Port Details'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<link rel="stylesheet" href="<?php echo e(asset('css/user-dashboard.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/ports-enhanced.css')); ?>">

<style>
    #port-detail-map {
        height: 400px;
        width: 100%;
        border-radius: 12px;
        z-index: 1;
    }
    
    .weather-widget {
        background: linear-gradient(135deg, #3b82f6, #1e40af);
        color: white;
        border-radius: 12px;
        padding: 20px;
    }
    
    .nearby-port-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    
    .nearby-port-item:hover {
        border-color: #f59e0b;
        background: #fef3c7;
        transform: translateY(-1px);
    }
    
    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: #f1f5f9;
        color: #475569;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
        margin-bottom: 20px;
    }
    
    .back-button:hover {
        background: #e2e8f0;
        color: #334155;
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

<div class="port-detail-page">
    
    <a href="<?php echo e(route('user.ports.index')); ?>" class="back-button">
        ← Back to Port Dashboard
    </a>

    
    <div class="port-header-detail">
        <div class="port-title-section">
            <div class="port-icon-large">⚓</div>
            <div class="port-title-info">
                <h1><?php echo e($port->port_name); ?></h1>
                <div class="port-country-detail">
                    <?php if($port->country?->flag_url): ?>
                        <img src="<?php echo e($port->country->flag_url); ?>" alt="<?php echo e($port->country->name); ?>">
                    <?php endif; ?>
                    <span><?php echo e($port->country->name ?? 'Unknown Country'); ?></span>
                </div>
            </div>
        </div>
        
        <div class="flex gap-4 flex-wrap">
            <div class="status-badge status-<?php echo e(strtolower($port->status ?? 'open')); ?>">
                <?php echo e($port->status ?? 'Open'); ?>

            </div>
            <div class="risk-badge risk-<?php echo e($port->congestion_level >= 70 ? 'high' : ($port->congestion_level >= 30 ? 'medium' : 'low')); ?>">
                <?php if($port->congestion_level >= 70): ?>
                    🔴 High Risk
                <?php elseif($port->congestion_level >= 30): ?>
                    🟡 Medium Risk
                <?php else: ?>
                    🟢 Low Risk
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="port-detail-grid">
        
        <div class="detail-section">
            <h3 class="section-title">
                📋 Port Information
            </h3>
            <div class="space-y-2">
                <div class="detail-item">
                    <span class="detail-label">UNLOCODE</span>
                    <span class="detail-value"><?php echo e($port->port_code ?? 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">City</span>
                    <span class="detail-value"><?php echo e($port->city ?: 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Latitude</span>
                    <span class="detail-value"><?php echo e($port->latitude ? number_format($port->latitude, 6) : 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Longitude</span>
                    <span class="detail-value"><?php echo e($port->longitude ? number_format($port->longitude, 6) : 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Port Size</span>
                    <span class="detail-value">
                        <?php if($port->capacity >= 50000): ?>
                            Large Port
                        <?php elseif($port->capacity >= 10000): ?>
                            Medium Port
                        <?php else: ?>
                            Small Port
                        <?php endif; ?>
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Capacity</span>
                    <span class="detail-value"><?php echo e($port->capacity ? number_format($port->capacity) . ' TEU' : 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Congestion Level</span>
                    <span class="detail-value"><?php echo e($port->congestion_level ?? 0); ?>%</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Last Updated</span>
                    <span class="detail-value"><?php echo e($port->updated_at ? $port->updated_at->format('M d, Y') : 'N/A'); ?></span>
                </div>
            </div>
        </div>

        
        <div class="detail-section weather-widget">
            <h3 class="section-title" style="color: white; margin-bottom: 16px;">
                🌤️ Current Weather
            </h3>
            <div class="grid grid-cols-2 gap-4 text-center">
                <div>
                    <div style="font-size: 24px; font-weight: bold;"><?php echo e($weather['temperature']); ?></div>
                    <div style="font-size: 12px; opacity: 0.8;">Temperature</div>
                </div>
                <div>
                    <div style="font-size: 16px; font-weight: 600;"><?php echo e($weather['condition']); ?></div>
                    <div style="font-size: 12px; opacity: 0.8;">Condition</div>
                </div>
                <div>
                    <div style="font-size: 16px; font-weight: 600;"><?php echo e($weather['humidity']); ?></div>
                    <div style="font-size: 12px; opacity: 0.8;">Humidity</div>
                </div>
                <div>
                    <div style="font-size: 16px; font-weight: 600;"><?php echo e($weather['wind_speed']); ?></div>
                    <div style="font-size: 12px; opacity: 0.8;">Wind Speed</div>
                </div>
            </div>
        </div>

        
        <div class="detail-section">
            <h3 class="section-title">
                🌍 Country Details
            </h3>
            <div class="space-y-2">
                <div class="detail-item">
                    <span class="detail-label">Country</span>
                    <span class="detail-value"><?php echo e($port->country->name ?? 'Unknown'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">ISO Code</span>
                    <span class="detail-value"><?php echo e($port->country->iso2 ?? 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Region</span>
                    <span class="detail-value"><?php echo e($port->country->region ?? 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Capital</span>
                    <span class="detail-value"><?php echo e($port->country->capital ?? 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Population</span>
                    <span class="detail-value"><?php echo e($port->country->population ? number_format($port->country->population) : 'N/A'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">GDP (USD)</span>
                    <span class="detail-value"><?php echo e($port->country->gdp ? '$' . number_format($port->country->gdp / 1000000000, 1) . 'B' : 'N/A'); ?></span>
                </div>
            </div>
        </div>

        
        <div class="detail-section">
            <h3 class="section-title">
                ⚠️ Risk Assessment
            </h3>
            <div class="space-y-2">
                <div class="detail-item">
                    <span class="detail-label">Overall Risk</span>
                    <span class="detail-value risk-badge risk-<?php echo e($port->congestion_level >= 70 ? 'high' : ($port->congestion_level >= 30 ? 'medium' : 'low')); ?>">
                        <?php if($port->congestion_level >= 70): ?>
                            🔴 High
                        <?php elseif($port->congestion_level >= 30): ?>
                            🟡 Medium
                        <?php else: ?>
                            🟢 Low
                        <?php endif; ?>
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Congestion Risk</span>
                    <span class="detail-value"><?php echo e($port->congestion_level ?? 0); ?>%</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Operational Status</span>
                    <span class="detail-value status-badge status-<?php echo e(strtolower($port->status ?? 'open')); ?>"><?php echo e($port->status ?? 'Open'); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Reliability</span>
                    <span class="detail-value">
                        <?php if($port->congestion_level < 30): ?>
                            Very High
                        <?php elseif($port->congestion_level < 50): ?>
                            High
                        <?php elseif($port->congestion_level < 70): ?>
                            Moderate
                        <?php else: ?>
                            Low
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    
    <?php if($port->latitude && $port->longitude): ?>
    <div class="detail-section">
        <h3 class="section-title">
            🗺️ Location Map
        </h3>
        <div id="port-detail-map"></div>
    </div>
    <?php endif; ?>

    
    <?php if($nearbyPorts->count() > 0): ?>
    <div class="detail-section">
        <h3 class="section-title">
            📍 Nearby Ports (within 100km)
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__currentLoopData = $nearbyPorts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nearby): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="nearby-port-item" onclick="window.location.href='<?php echo e(route('user.ports.show', $nearby->id)); ?>'">
                    <div class="port-icon" style="width: 32px; height: 32px; font-size: 14px;">⚓</div>
                    <div class="flex-1">
                        <h5 class="font-medium text-slate-800 text-sm"><?php echo e($nearby->port_name); ?></h5>
                        <p class="text-xs text-slate-500 flex items-center gap-1">
                            <?php if($nearby->country?->flag_url): ?>
                                <img src="<?php echo e($nearby->country->flag_url); ?>" class="w-4 h-3 rounded-sm object-cover" alt="">
                            <?php endif; ?>
                            <?php echo e($nearby->country->name ?? 'Unknown'); ?>

                        </p>
                    </div>
                    <div class="text-right">
                        <div class="status-badge status-<?php echo e(strtolower($nearby->status ?? 'open')); ?> text-xs">
                            <?php echo e($nearby->status ?? 'Open'); ?>

                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="flex gap-4 justify-center mt-8">
        <a href="<?php echo e(route('user.ports.index')); ?>" class="port-btn port-btn-secondary" style="padding: 12px 24px;">
            ← Back to Ports
        </a>
        <?php if($port->latitude && $port->longitude): ?>
        <button onclick="showOnGoogleMaps()" class="port-btn port-btn-primary" style="padding: 12px 24px;">
            🌍 Open in Google Maps
        </button>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if($port->latitude && $port->longitude): ?>
    // Initialize detail map
    const detailMap = L.map('port-detail-map').setView([<?php echo e($port->latitude); ?>, <?php echo e($port->longitude); ?>], 12);
    
    // Add satellite and street view layers
    const streetLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    });
    
    const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: '© Esri'
    });
    
    // Add default layer
    streetLayer.addTo(detailMap);
    
    // Layer control
    const baseLayers = {
        "Street": streetLayer,
        "Satellite": satelliteLayer
    };
    
    L.control.layers(baseLayers).addTo(detailMap);
    
    // Add large port marker
    const portIcon = L.divIcon({
        html: '<div style="background: #f59e0b; border: 3px solid white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 20px; color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.3); animation: pulse 2s infinite;">⚓</div>',
        className: 'port-detail-marker',
        iconSize: [40, 40],
        iconAnchor: [20, 20]
    });
    
    const marker = L.marker([<?php echo e($port->latitude); ?>, <?php echo e($port->longitude); ?>], { icon: portIcon })
        .addTo(detailMap)
        .bindPopup(`
            <div style="text-align: center; font-family: system-ui;">
                <h4 style="margin: 0 0 8px 0; font-size: 16px;"><?php echo e($port->port_name); ?></h4>
                <p style="margin: 0; color: #64748b;"><?php echo e($port->country->name ?? 'Unknown'); ?></p>
            </div>
        `);
    
    // Add nearby ports markers
    <?php if($nearbyPorts->count() > 0): ?>
    <?php $__currentLoopData = $nearbyPorts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nearby): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($nearby->latitude && $nearby->longitude): ?>
        const nearbyIcon<?php echo e($loop->index); ?> = L.divIcon({
            html: '<div style="background: #3b82f6; border: 2px solid white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">⚓</div>',
            className: 'nearby-port-marker',
            iconSize: [24, 24],
            iconAnchor: [12, 12]
        });
        
        L.marker([<?php echo e($nearby->latitude); ?>, <?php echo e($nearby->longitude); ?>], { icon: nearbyIcon<?php echo e($loop->index); ?> })
            .addTo(detailMap)
            .bindPopup(`
                <div style="text-align: center; font-family: system-ui;">
                    <h5 style="margin: 0 0 4px 0; font-size: 14px;"><?php echo e($nearby->port_name); ?></h5>
                    <p style="margin: 0; color: #64748b; font-size: 12px;"><?php echo e($nearby->country->name ?? 'Unknown'); ?></p>
                    <a href="<?php echo e(route('user.ports.show', $nearby->id)); ?>" style="display: inline-block; margin-top: 6px; padding: 4px 8px; background: #f59e0b; color: white; text-decoration: none; border-radius: 4px; font-size: 11px;">View Details</a>
                </div>
            `);
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
    
    // Resize handler
    window.addEventListener('resize', function() {
        setTimeout(() => detailMap.invalidateSize(), 100);
    });
    
    // Global function to open in Google Maps
    window.showOnGoogleMaps = function() {
        const url = `https://www.google.com/maps?q=<?php echo e($port->latitude); ?>,<?php echo e($port->longitude); ?>&z=15`;
        window.open(url, '_blank');
    };
    <?php endif; ?>
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/user/ports/show.blade.php ENDPATH**/ ?>