<!DOCTYPE html>
<html>
<head>
    <title>Port Dashboard Test</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <link rel="stylesheet" href="{{ asset('css/ports-enhanced.css') }}">
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .test-section { background: #f0f9ff; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .success { background: #f0fdf4; border-left: 4px solid #22c55e; }
        .error { background: #fef2f2; border-left: 4px solid #ef4444; }
        .info { background: #f8fafc; border-left: 4px solid #64748b; }
    </style>
</head>
<body>
    <h1>🧪 Port Dashboard Debug Test</h1>

    <div class="test-section info">
        <h3>📊 Data Summary</h3>
        <ul>
            <li>Total Ports: <strong>{{ $stats['total'] ?? 'N/A' }}</strong></li>
            <li>Ports with Coordinates: <strong>{{ $ports->count() }}</strong></li>
            <li>Countries Available: <strong>{{ $countries->count() }}</strong></li>
            <li>Major Ports: <strong>{{ $stats['major'] ?? 'N/A' }}</strong></li>
        </ul>
    </div>

    @if($ports->count() > 0)
    <div class="test-section success">
        <h3>✅ Data Loaded Successfully</h3>
        <p>Sample Port: <strong>{{ $ports->first()->port_name }}</strong> ({{ $ports->first()->country->name ?? 'Unknown' }})</p>
    </div>
    @else
    <div class="test-section error">
        <h3>❌ No Port Data Found</h3>
        <p>Check database and port coordinates</p>
    </div>
    @endif

    <div class="test-section">
        <h3>🗺️ Map Panel Test</h3>
        <div class="map-panel-wrapper" style="height: 400px;">
            <div class="map-section">
                <div id="port-map" style="height: 100%; background: #e5e7eb; display: flex; align-items: center; justify-content: center;">
                    Map Container - Ready for Leaflet
                </div>
            </div>
            <div class="port-side-panel" id="test-panel">
                <div class="port-side-panel-inner">
                    <div class="psp-header">
                        <div class="psp-header-icon">⚓</div>
                        <div class="psp-header-info">
                            <div class="psp-port-name">Test Port</div>
                            <div class="psp-port-country">Test Country</div>
                        </div>
                        <button class="psp-close" onclick="closePanel()">✕</button>
                    </div>
                    <div class="psp-body">
                        <div class="psp-stat-grid">
                            <div class="psp-stat">
                                <div class="psp-stat-label">Status</div>
                                <div class="psp-stat-value">Active</div>
                            </div>
                            <div class="psp-stat">
                                <div class="psp-stat-label">Size</div>
                                <div class="psp-stat-value">Large</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div style="margin: 10px 0;">
            <button onclick="openPanel()" style="background: #3b82f6; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; margin: 5px;">
                🔓 Open Panel
            </button>
            <button onclick="closePanel()" style="background: #ef4444; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; margin: 5px;">
                🔒 Close Panel
            </button>
        </div>
    </div>

    <div class="test-section">
        <h3>📝 CSS Test Results</h3>
        <div id="css-test-results">Testing CSS...</div>
    </div>

    @if($ports->count() > 0)
    <div class="test-section">
        <h3>🌐 JavaScript Data Test</h3>
        <pre id="js-data-test">Loading...</pre>
    </div>
    @endif

    <script>
        function openPanel() {
            document.getElementById('test-panel').classList.add('open');
        }

        function closePanel() {
            document.getElementById('test-panel').classList.remove('open');
        }

        // Test CSS
        window.addEventListener('load', function() {
            const panel = document.getElementById('test-panel');
            const computed = getComputedStyle(panel);
            
            let cssResults = [];
            cssResults.push(`Display: ${computed.display}`);
            cssResults.push(`Flex-basis: ${computed.flexBasis}`);
            cssResults.push(`Transition: ${computed.transition}`);
            
            document.getElementById('css-test-results').innerHTML = cssResults.join('<br>');

            @if($ports->count() > 0)
            // Test JavaScript data format
            const portsData = {!! collect($ports)->map(function($port) {
                return [
                    'id' => $port->id,
                    'name' => $port->port_name,
                    'code' => $port->port_code,
                    'country' => $port->country->name ?? 'Unknown',
                    'lat' => (float) $port->latitude,
                    'lng' => (float) $port->longitude,
                    'status' => $port->status ?? 'Open',
                    'capacity' => (int) $port->capacity,
                    'congestion_level' => (int) $port->congestion_level,
                    'flag_url' => $port->country->flag_url ?? null,
                ];
            })->take(3)->toJson() !!};

            document.getElementById('js-data-test').textContent = JSON.stringify(portsData, null, 2);
            @endif
        });
    </script>
</body>
</html>