@extends('layouts.public')

@section('title', 'Live Dashboard — DaisyRisk Global Supply Chain Risk Intelligence')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top center, #FFFFFF 0%, #FFF8EA 100%);
            color: #1F2937;
            line-height: 1.5;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Risk Map Panel System for Public Dashboard */
        .public-risk-map-wrapper {
            display: flex;
            gap: 0;
            align-items: stretch;
            width: 100%;
            min-height: 500px;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 10;
        }

        /* Public Risk Panel - slides from left */
        .public-risk-panel {
            flex: 0 0 0px;
            width: 0;
            min-width: 0;
            overflow: hidden;
            transition: flex-basis 300ms cubic-bezier(0.4,0,0.2,1),
                        width 300ms cubic-bezier(0.4,0,0.2,1);
            background: #fff;
            border-right: 0px solid #E2E8F0;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .public-risk-panel.open {
            flex: 0 0 320px;
            width: 320px;
            border-right-width: 1px;
        }

        .public-risk-panel-inner {
            width: 320px;
            height: 100%;
            display: flex;
            flex-direction: column;
            opacity: 0;
            transform: translateX(-20px);
            transition: opacity 200ms ease 100ms, transform 200ms ease 100ms;
        }

        .public-risk-panel.open .public-risk-panel-inner {
            opacity: 1;
            transform: translateX(0);
        }

        .public-map-section {
            flex: 1 1 auto;
            min-width: 0;
            transition: flex-basis 300ms cubic-bezier(0.4,0,0.2,1);
            position: relative;
        }

        /* Public Panel Styling */
        .prp-header {
            padding: 16px 20px;
            background: linear-gradient(135deg, #F8FAFC, #F1F5F9);
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .prp-flag {
            width: 40px;
            height: 28px;
            border-radius: 4px;
            object-fit: cover;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .prp-country-info {
            flex: 1;
            min-width: 0;
        }

        .prp-country-name {
            font-size: 16px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 2px;
        }

        .prp-country-region {
            font-size: 12px;
            color: #6B7280;
        }

        .prp-close {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: none;
            border: 1px solid #E5E7EB;
            color: #9CA3AF;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
        }

        .prp-close:hover {
            background: #FEF2F2;
            border-color: #FCA5A5;
            color: #DC2626;
        }

        .prp-risk-score {
            padding: 20px;
            text-align: center;
            background: #F9FAFB;
            border-bottom: 1px solid #E5E7EB;
        }

        .prp-risk-value {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .prp-risk-level {
            font-size: 14px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 16px;
            display: inline-block;
        }

        .prp-body {
            flex: 1;
            overflow-y: auto;
            padding: 16px 20px;
            background: #FAFAFA;
        }

        .prp-breakdown-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            margin-bottom: 6px;
        }

        .prp-breakdown-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .prp-breakdown-value {
            font-size: 14px;
            font-weight: 700;
            color: #1F2937;
        }

        .prp-breakdown-total {
            background: #FEF3C7;
            border-color: #F59E0B;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 10;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #F3F4F6;
            background: white;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo img {
            width: 40px;
            height: 40px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: #1F2937;
        }

        .logo-text span {
            color: #F59E0B;
        }

        .logo-subtitle {
            font-size: 11px;
            color: #6B7280;
            display: block;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-outline {
            background: white;
            color: #1F2937;
            border: 1px solid #E5E7EB;
        }

        .btn-outline:hover {
            background: #F9FAFB;
        }

        .btn-primary {
            background: #F59E0B;
            color: white;
        }

        .btn-primary:hover {
            background: #D97706;
        }

        /* Main Content */
        .main-content {
            padding: 32px 0;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
        }

        .page-title span {
            color: #F59E0B;
        }

        .page-subtitle {
            font-size: 14px;
            color: #6B7280;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-top: 4px solid;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            position: relative;
            z-index: 10;
        }

        .stat-card.yellow { border-top-color: #F59E0B; }
        .stat-card.purple { border-top-color: #8B5CF6; }
        .stat-card.orange { border-top-color: #F97316; }
        .stat-card.blue { border-top-color: #3B82F6; }
        .stat-card.green { border-top-color: #10B981; }

        .stat-icon {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 12px;
            color: #6B7280;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #1F2937;
        }

        .stat-meta {
            font-size: 11px;
            color: #9CA3AF;
            margin-top: 4px;
        }

        .stat-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            margin-top: 4px;
        }

        .badge-global { background: #E0E7FF; color: #4F46E5; }
        .badge-wikipedia { background: #FEF3C7; color: #92400E; }
        .badge-realtime { background: #D1FAE5; color: #065F46; }

        /* Map Section */
        .map-section {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 24px;
            margin-bottom: 32px;
        }

        .map-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            position: relative;
            z-index: 10;
        }

        .map-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .map-title {
            font-size: 18px;
            font-weight: 700;
        }

        .map-date {
            font-size: 12px;
            color: #6B7280;
        }

        #riskMap {
            height: 400px;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .map-legend {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 12px;
        }

        .legend-bar {
            flex: 1;
            height: 8px;
            background: linear-gradient(to right, #10B981, #F59E0B, #EF4444);
            border-radius: 4px;
            margin: 0 12px;
        }

        .legend-text {
            font-size: 11px;
            color: #6B7280;
            font-weight: 600;
        }

        .map-link {
            text-align: center;
            margin-top: 12px;
        }

        .map-link a {
            color: #F59E0B;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .map-link a:hover {
            text-decoration: underline;
        }

        /* Top 10 List */
        .top10-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            position: relative;
            z-index: 10;
        }

        .top10-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .top10-title {
            font-size: 16px;
            font-weight: 700;
        }

        .top10-link {
            font-size: 12px;
            color: #F59E0B;
            text-decoration: none;
            font-weight: 600;
        }

        .top10-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .top10-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 8px;
            background: #F9FAFB;
            transition: background 0.2s;
        }

        .top10-item:hover {
            background: #F3F4F6;
        }

        .top10-flag {
            width: 32px;
            height: 24px;
            border-radius: 4px;
            object-fit: cover;
        }

        .top10-info {
            flex: 1;
        }

        .top10-country {
            font-size: 13px;
            font-weight: 600;
            color: #1F2937;
        }

        .top10-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            margin-top: 2px;
        }

        .badge-high { background: #FEE2E2; color: #991B1B; }
        .badge-medium { background: #FEF3C7; color: #92400E; }
        .badge-low { background: #D1FAE5; color: #065F46; }

        .top10-score {
            font-size: 16px;
            font-weight: 700;
            color: #1F2937;
        }

        /* Flower Decorations */
        .flower-decoration {
            position: fixed;
            pointer-events: none;
            z-index: 0;
            user-select: none;
        }

        .flower-left {
            bottom: -150px;
            left: -150px;
            width: 380px;
            height: auto;
            opacity: 0.07;
        }

        .flower-right {
            bottom: -100px;
            right: -100px;
            width: 300px;
            height: auto;
            opacity: 0.05;
        }

        @media (max-width: 1024px) {
            .flower-left {
                width: 300px;
                bottom: -100px;
                left: -100px;
            }
            .flower-right {
                width: 250px;
                bottom: -80px;
                right: -80px;
            }
        }

        @media (max-width: 768px) {
            .map-section {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .flower-left {
                width: 220px;
                bottom: -70px;
                left: -70px;
            }
            .flower-right {
                width: 180px;
                bottom: -50px;
                right: -50px;
            }
        }
    </style>
</head>
<body>
    <!-- Flower Decorations -->
    <img src="{{ asset('assets/bunga1.png') }}" alt="" class="flower-decoration flower-left">
    <img src="{{ asset('assets/bunga2.png') }}" alt="" class="flower-decoration flower-right">

    <!-- Header -->
    <header class="header">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            <div class="logo">
                <img src="{{ asset('assets/logorisk.png') }}" alt="DaisyRisk Logo">
                <div>
                    <div class="logo-text">Daisy<span>Risk</span></div>
                    <span class="logo-subtitle">Global Supply Chain Risk Intelligence</span>
                </div>
            </div>
            <div class="header-actions">
                <a href="{{ route('login') }}" class="btn btn-outline">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <h1 class="page-title">Live Dashboard <span>📊</span></h1>
                    <p class="page-subtitle">Data Publik</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <!-- Total Negara -->
                <div class="stat-card yellow">
                    <div class="stat-icon">🌍</div>
                    <div class="stat-label">Total Negara</div>
                    <div class="stat-value">{{ number_format($stats['countries']) }}</div>
                    <div class="stat-meta">Negara terpantau</div>
                    <div class="stat-badge badge-global">Global</div>
                </div>

                <!-- Risiko Tinggi -->
                <div class="stat-card purple">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-label">Risiko Tinggi</div>
                    <div class="stat-value">{{ number_format($stats['high_risk']) }}</div>
                    <div class="stat-meta">Negara level high</div>
                    <div class="stat-badge badge-wikipedia">Wikipedia</div>
                </div>

                <!-- Total Pelabuhan -->
                <div class="stat-card orange">
                    <div class="stat-icon">⚓</div>
                    <div class="stat-label">Total Pelabuhan</div>
                    <div class="stat-value">{{ number_format($stats['ports']) }}</div>
                    <div class="stat-meta">Pelabuhan strategis</div>
                    <div class="stat-badge badge-global">Global</div>
                </div>

                <!-- API Aktif -->
                <div class="stat-card blue">
                    <div class="stat-icon">📡</div>
                    <div class="stat-label">API Aktif</div>
                    <div class="stat-value">{{ $stats['api_active'] }}</div>
                    <div class="stat-meta">Sumber data eksternal</div>
                    <div class="stat-badge badge-realtime">Real-time</div>
                </div>

                <!-- Berita Hari Ini -->
                <div class="stat-card green">
                    <div class="stat-icon">📰</div>
                    <div class="stat-label">Berita Hari Ini</div>
                    <div class="stat-value">{{ number_format($stats['news_today']) }}</div>
                    <div class="stat-meta">Berita masuk hari ini</div>
                    <div class="stat-badge badge-realtime">Terbaru</div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="map-section">
                <!-- Map -->
                <div class="map-container">
                    <div class="map-header">
                        <h2 class="map-title">Peta Risiko Rantai Pasok Global</h2>
                        <div class="map-date">Data real-time (Update: 12 Jul 2026 • 10:35 WIB)</div>
                    </div>
                    <div id="riskMap"></div>
                    <div class="map-legend">
                        <span class="legend-text">Rendah</span>
                        <div class="legend-bar"></div>
                        <span class="legend-text">Tinggi</span>
                    </div>
                    <div class="map-link">
                        <a href="{{ route('login') }}">Login untuk akses fitur lengkap →</a>
                    </div>
                </div>

                <!-- Top 10 Countries -->
                <div class="top10-container">
                    <div class="top10-header">
                        <h3 class="top10-title">10 Negara Risiko Tertinggi</h3>
                        <a href="{{ route('login') }}" class="top10-link">Lihat Semua →</a>
                    </div>
                    <div class="top10-list">
                        @forelse($topRiskCountries as $risk)
                            <div class="top10-item">
                                @if($risk->country && $risk->country->flag_url)
                                    <img src="{{ $risk->country->flag_url }}" alt="{{ $risk->country->name }}" class="top10-flag">
                                @else
                                    <div class="top10-flag" style="background: #E5E7EB;"></div>
                                @endif
                                <div class="top10-info">
                                    <div class="top10-country">{{ $risk->country->name ?? 'Unknown' }}</div>
                                    <span class="top10-badge {{ $risk->risk_level === 'High' || $risk->risk_level === 'Critical' ? 'badge-high' : ($risk->risk_level === 'Medium' ? 'badge-medium' : 'badge-low') }}">
                                        {{ $risk->risk_level }}
                                    </span>
                                </div>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div class="top10-score">{{ number_format($risk->total_score, 1) }}</div>
                                    @if($risk->country?->iso2)
                                    <a href="{{ route('login') }}?redirect={{ urlencode(route('user.countries.show', $risk->country->iso2)) }}" 
                                       style="padding: 4px 8px; background: #F59E0B; color: white; text-decoration: none; border-radius: 4px; font-size: 11px; font-weight: 600; transition: background 0.2s;"
                                       onmouseover="this.style.background='#D97706'" onmouseout="this.style.background='#F59E0B'"
                                       title="Login untuk melihat detail negara {{ $risk->country->name }}">
                                        View
                                    </a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p style="text-align: center; color: #9CA3AF; font-size: 14px;">No data available</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize map
        const map = L.map('riskMap').setView([20, 0], 2);

        // Add tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 18,
        }).addTo(map);

        // Countries data
        const countriesData = @json($countriesMapData);

        // Add markers
        countriesData.forEach(country => {
            // Determine color based on risk level
            let color = '#10B981'; // green (low)
            if (country.risk_score >= 70) {
                color = '#EF4444'; // red (high/critical)
            } else if (country.risk_score >= 40) {
                color = '#F59E0B'; // yellow (medium)
            }

            // Create marker
            const marker = L.circleMarker([country.lat, country.lng], {
                radius: 6,
                fillColor: color,
                color: '#fff',
                weight: 1,
                opacity: 1,
                fillOpacity: 0.7
            }).addTo(map);

            // Tooltip
            marker.bindTooltip(`<strong>${country.name}</strong><br>Risk: ${country.risk_score.toFixed(1)}`, {
                direction: 'top',
                offset: [0, -5]
            });
        });
    </script>
</body>
</html>
