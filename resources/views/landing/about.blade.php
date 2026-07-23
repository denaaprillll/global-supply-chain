@extends('layouts.public')

@section('title', 'About - DaisyRisk Global Supply Chain Intelligence')

@section('content')
<div style="animation: fadeInUp 0.6s ease-out;">

    {{-- ========== 1. HERO SECTION ========== --}}
    <section style="padding: var(--spacing-2xl) 0; position: relative;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-2xl); align-items: center;">
            {{-- Left Column --}}
            <div>
                <div style="display: inline-flex; align-items: center; gap: var(--spacing-sm); background: var(--primary-yellow-light); color: var(--primary-orange); padding: var(--spacing-md) var(--spacing-lg); border-radius: 20px; font-size: 14px; font-weight: 600; margin-bottom: var(--spacing-lg); border: 1px solid rgba(245, 158, 11, 0.2);">
                    <span>🌼</span>
                    Global Supply Chain Risk Intelligence Platform
                </div>

                <h1 style="font-size: 2.5rem; font-weight: 900; line-height: 1.15; color: var(--text-dark); margin-bottom: var(--spacing-lg);">
                    Tentang <span style="color: var(--primary-orange);">DaisyRisk</span><br>
                    Platform Analisis Risiko<br>
                    Rantai Pasok Global
                </h1>

                <p style="font-size: 1rem; color: var(--text-muted); line-height: 1.8; margin-bottom: var(--spacing-lg); max-width: 500px;">
                    DaisyRisk adalah platform Supply Chain Risk Intelligence yang mengintegrasikan berbagai sumber data global secara real-time untuk membantu perusahaan memonitor risiko, menganalisis kondisi negara, dan mengambil keputusan bisnis yang lebih cepat dan akurat.
                </p>

                <div style="display: flex; gap: var(--spacing-md); flex-wrap: wrap;">
                    <a href="{{ route('landing.countries') }}" class="dr-btn dr-btn-primary">
                        🌍 Explore Countries
                    </a>
                    <a href="{{ route('user.dashboard') }}" class="dr-btn dr-btn-secondary">
                        📊 Lihat Dashboard
                    </a>
                </div>
            </div>

            {{-- Right Column --}}
            <div>
                <img src="{{ asset('images/about/about-dashboard.png') }}" 
                     style="width: 100%; height: auto; border-radius: 16px; box-shadow: 0 20px 60px rgba(212, 160, 23, 0.15);" 
                     alt="About DaisyRisk">
            </div>
        </div>
    </section>

    {{-- ========== 2. WHY CHOOSE DAISYRISK ========== --}}
    <section style="padding: var(--spacing-2xl) 0; border-top: 1px solid var(--border-light);">
        <h2 class="text-center mb-2xl" style="font-size: 2.25rem;">Mengapa Memilih DaisyRisk?</h2>

        <div class="dr-grid dr-grid-3">
            {{-- Global Coverage --}}
            <div class="dr-card" style="transition: var(--transition);">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-lg);">🌍</div>
                <h4>Global Coverage</h4>
                <p class="text-muted">Pantau lebih dari 190 negara dengan data real-time dan akurat.</p>
            </div>

            {{-- Real-time Weather --}}
            <div class="dr-card" style="transition: var(--transition);">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-lg);">🌦️</div>
                <h4>Real-time Weather</h4>
                <p class="text-muted">Monitoring cuaca dunia secara real-time untuk early warning.</p>
            </div>

            {{-- Economic Intelligence --}}
            <div class="dr-card" style="transition: var(--transition);">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-lg);">💱</div>
                <h4>Economic Intelligence</h4>
                <p class="text-muted">GDP, Inflasi, Currency - data ekonomi terintegrasi lengkap.</p>
            </div>

            {{-- Port Monitoring --}}
            <div class="dr-card" style="transition: var(--transition);">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-lg);">⚓</div>
                <h4>Port Monitoring</h4>
                <p class="text-muted">Pemantauan 4,300+ pelabuhan dunia dengan status terkini.</p>
            </div>

            {{-- News Intelligence --}}
            <div class="dr-card" style="transition: var(--transition);">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-lg);">📰</div>
                <h4>News Intelligence</h4>
                <p class="text-muted">Analisis berita global dengan sentimen processing otomatis.</p>
            </div>

            {{-- Risk Scoring --}}
            <div class="dr-card" style="transition: var(--transition);">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-lg);">📊</div>
                <h4>Risk Scoring</h4>
                <p class="text-muted">Perhitungan risiko otomatis menggunakan AI dan multiple indikator.</p>
            </div>
        </div>
    </section>

    {{-- ========== 3. HOW IT WORKS ========== --}}
    <section style="padding: var(--spacing-2xl) 0; border-top: 1px solid var(--border-light);">
        <h2 class="text-center mb-2xl" style="font-size: 2.25rem;">Cara Kerja Platform</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-xl);">
            {{-- Step 1: Data Collection --}}
            <div class="dr-card text-center">
                <div style="font-size: 3rem; margin-bottom: var(--spacing-md);">📥</div>
                <h4>Data Collection</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: var(--spacing-md) 0;">Open Meteo • World Bank • Exchange Rate • GNews • Port DB</p>
                <div style="color: var(--primary-orange); font-weight: 700;">↓</div>
            </div>

            {{-- Step 2: Data Validation --}}
            <div class="dr-card text-center">
                <div style="font-size: 3rem; margin-bottom: var(--spacing-md);">✓</div>
                <h4>Data Validation</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: var(--spacing-md) 0;">Membersihkan dan memverifikasi data dari semua sumber</p>
                <div style="color: var(--primary-orange); font-weight: 700;">↓</div>
            </div>

            {{-- Step 3: Risk Analysis --}}
            <div class="dr-card text-center">
                <div style="font-size: 3rem; margin-bottom: var(--spacing-md);">🔍</div>
                <h4>Risk Analysis</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: var(--spacing-md) 0;">Menghitung skor risiko dengan machine learning algorithm</p>
                <div style="color: var(--primary-orange); font-weight: 700;">↓</div>
            </div>

            {{-- Step 4: Visualization --}}
            <div class="dr-card text-center">
                <div style="font-size: 3rem; margin-bottom: var(--spacing-md);">📊</div>
                <h4>Visualization</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: var(--spacing-md) 0;">Dashboard interaktif dengan peta risiko real-time</p>
                <div style="color: var(--primary-orange); font-weight: 700;">↓</div>
            </div>

            {{-- Step 5: Decision Support --}}
            <div class="dr-card text-center">
                <div style="font-size: 3rem; margin-bottom: var(--spacing-md);">💡</div>
                <h4>Decision Support</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: var(--spacing-md) 0;">Memberikan insight dan rekomendasi untuk bisnis Anda</p>
            </div>
        </div>
    </section>

    {{-- ========== 4. PLATFORM FEATURES ========== --}}
    <section style="padding: var(--spacing-2xl) 0; border-top: 1px solid var(--border-light);">
        <h2 class="text-center mb-2xl" style="font-size: 2.25rem;">Fitur Utama Platform</h2>

        <div class="dr-grid dr-grid-4">
            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-md);">🌍</div>
                <h4>Countries Intelligence</h4>
                <p class="text-muted">Database negara dengan GDP, ekonomi, dan risk scoring</p>
            </div>

            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-md);">🚢</div>
                <h4>Port Explorer</h4>
                <p class="text-muted">Jelajahi 4,300+ pelabuhan global dengan status detail</p>
            </div>

            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-md);">🌦️</div>
                <h4>Weather Monitoring</h4>
                <p class="text-muted">Real-time weather tracking untuk setiap lokasi global</p>
            </div>

            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-md);">💱</div>
                <h4>Currency Dashboard</h4>
                <p class="text-muted">Pantau nilai tukar dan volatilitas mata uang global</p>
            </div>

            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-md);">📰</div>
                <h4>News Intelligence</h4>
                <p class="text-muted">Agregasi berita dengan analisis sentimen terkini</p>
            </div>

            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-md);">📊</div>
                <h4>Compare Countries</h4>
                <p class="text-muted">Bandingkan risiko dan indikator antar negara</p>
            </div>

            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-md);">📈</div>
                <h4>Visual Analytics</h4>
                <p class="text-muted">Grafik interaktif dan visualisasi data komprehensif</p>
            </div>

            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; margin-bottom: var(--spacing-md);">⭐</div>
                <h4>Watchlist</h4>
                <p class="text-muted">Monitor negara dan pelabuhan favorit dengan alerts</p>
            </div>
        </div>
    </section>

    {{-- ========== 5. DATA SOURCES ========== --}}
    <section style="padding: var(--spacing-2xl) 0; border-top: 1px solid var(--border-light);">
        <h2 class="text-center mb-2xl" style="font-size: 2.25rem;">Sumber Data Global</h2>

        <div class="dr-grid dr-grid-4">
            <div class="dr-card text-center">
                <img src="{{ asset('images/apis/openmeteo.png') }}" style="height: 60px; margin-bottom: var(--spacing-lg); object-fit: contain;" alt="Open Meteo">
                <h4>Open Meteo</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted);">Weather API global real-time</p>
            </div>

            <div class="dr-card text-center">
                <img src="{{ asset('images/apis/worldbank.png') }}" style="height: 60px; margin-bottom: var(--spacing-lg); object-fit: contain;" alt="World Bank">
                <h4>World Bank</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted);">Economic indicators data</p>
            </div>

            <div class="dr-card text-center">
                <img src="{{ asset('images/apis/exchangerate.png') }}" style="height: 60px; margin-bottom: var(--spacing-lg); object-fit: contain;" alt="ExchangeRate API">
                <h4>ExchangeRate API</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted);">Currency rates updated</p>
            </div>

            <div class="dr-card text-center">
                <img src="{{ asset('images/apis/gnews.png') }}" style="height: 60px; margin-bottom: var(--spacing-lg); object-fit: contain;" alt="GNews">
                <h4>GNews</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted);">News aggregation API</p>
            </div>

            <div class="dr-card text-center">
                <img src="{{ asset('images/apis/openstreetmap.png') }}" style="height: 60px; margin-bottom: var(--spacing-lg); object-fit: contain;" alt="OpenStreetMap">
                <h4>OpenStreetMap</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted);">Geospatial data</p>
            </div>

            <div class="dr-card text-center">
                <img src="{{ asset('images/apis/restcountries.png') }}" style="height: 60px; margin-bottom: var(--spacing-lg); object-fit: contain;" alt="REST Countries">
                <h4>REST Countries</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted);">Country information API</p>
            </div>

            <div class="dr-card text-center">
                <img src="{{ asset('images/apis/portdatabase.png') }}" style="height: 60px; margin-bottom: var(--spacing-lg); object-fit: contain;" alt="Port Database">
                <h4>Port Database</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted);">Global ports data</p>
            </div>

            <div class="dr-card text-center">
                <div style="height: 60px; margin-bottom: var(--spacing-lg); display: flex; align-items: center; justify-content: center;">
                    <span style="font-size: 2rem;">+</span>
                </div>
                <h4>Lebih Banyak</h4>
                <p style="font-size: 0.875rem; color: var(--text-muted);">Terus menambah sources</p>
            </div>
        </div>
    </section>

    {{-- ========== 6. TECHNOLOGY STACK ========== --}}
    <section style="padding: var(--spacing-2xl) 0; border-top: 1px solid var(--border-light);">
        <h2 class="text-center mb-2xl" style="font-size: 2.25rem;">Technology Stack</h2>

        <div class="dr-grid dr-grid-2">
            <div class="dr-card">
                <h4 style="margin-bottom: var(--spacing-lg);">⚙️ Backend</h4>
                <ul style="list-style: none;">
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--border-lighter); color: var(--text-body);">
                        <span style="font-weight: 600;">Laravel</span> - PHP Framework
                    </li>
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--border-lighter); color: var(--text-body);">
                        <span style="font-weight: 600;">MySQL</span> - Database
                    </li>
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--border-lighter); color: var(--text-body);">
                        <span style="font-weight: 600;">REST API</span> - API Architecture
                    </li>
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--border-lighter); color: var(--text-body);">
                        <span style="font-weight: 600;">Scheduler</span> - Automated Tasks
                    </li>
                    <li style="padding: var(--spacing-sm) 0; color: var(--text-body);">
                        <span style="font-weight: 600;">Queue</span> - Job Processing
                    </li>
                </ul>
            </div>

            <div class="dr-card">
                <h4 style="margin-bottom: var(--spacing-lg);">🎨 Frontend</h4>
                <ul style="list-style: none;">
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--border-lighter); color: var(--text-body);">
                        <span style="font-weight: 600;">Blade</span> - Templating
                    </li>
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--border-lighter); color: var(--text-body);">
                        <span style="font-weight: 600;">JavaScript</span> - Interactivity
                    </li>
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--border-lighter); color: var(--text-body);">
                        <span style="font-weight: 600;">Chart.js</span> - Data Visualization
                    </li>
                    <li style="padding: var(--spacing-sm) 0; border-bottom: 1px solid var(--border-lighter); color: var(--text-body);">
                        <span style="font-weight: 600;">Leaflet</span> - Interactive Maps
                    </li>
                    <li style="padding: var(--spacing-sm) 0; color: var(--text-body);">
                        <span style="font-weight: 600;">AJAX</span> - Dynamic Updates
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- ========== 7. PLATFORM STATISTICS ========== --}}
    <section style="padding: var(--spacing-2xl) 0; border-top: 1px solid var(--border-light);">
        <h2 class="text-center mb-2xl" style="font-size: 2.25rem;">Platform Statistics</h2>

        <div class="dr-grid dr-grid-4">
            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary-orange); margin-bottom: var(--spacing-md);">190+</div>
                <h4>Countries</h4>
                <p class="text-muted">Global coverage dengan data lengkap</p>
            </div>

            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary-orange); margin-bottom: var(--spacing-md);">4,300+</div>
                <h4>Ports</h4>
                <p class="text-muted">Pelabuhan internasional terintegrasi</p>
            </div>

            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary-orange); margin-bottom: var(--spacing-md);">7+</div>
                <h4>Integrated APIs</h4>
                <p class="text-muted">Data sources terpercaya terintegrasi</p>
            </div>

            <div class="dr-card text-center">
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary-orange); margin-bottom: var(--spacing-md);">24/7</div>
                <h4>Real-time</h4>
                <p class="text-muted">Monitoring berkelanjutan sepanjang waktu</p>
            </div>
        </div>
    </section>

    {{-- ========== 8. VISION & MISSION ========== --}}
    <section style="padding: var(--spacing-2xl) 0; border-top: 1px solid var(--border-light);">
        <h2 class="text-center mb-2xl" style="font-size: 2.25rem;">Visi & Misi Kami</h2>

        <div class="dr-grid dr-grid-2">
            <div class="dr-card" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.05), rgba(217, 119, 6, 0.05)); border: 2px solid var(--primary-yellow);">
                <div style="font-size: 3rem; margin-bottom: var(--spacing-lg);">👁️</div>
                <h3 style="color: var(--primary-orange); margin-bottom: var(--spacing-lg);">Visi Kami</h3>
                <p style="color: var(--text-body); line-height: 1.8;">
                    Menjadi platform Supply Chain Risk Intelligence yang membantu perusahaan dalam pengambilan keputusan berbasis data.
                </p>
            </div>

            <div class="dr-card" style="background: linear-gradient(135deg, rgba(217, 119, 6, 0.05), rgba(127, 176, 105, 0.05)); border: 2px solid #7FB069;">
                <div style="font-size: 3rem; margin-bottom: var(--spacing-lg);">🎯</div>
                <h3 style="color: #7FB069; margin-bottom: var(--spacing-lg);">Misi Kami</h3>
                <ul style="list-style: none; color: var(--text-body); line-height: 1.8;">
                    <li style="margin-bottom: var(--spacing-md);">✓ Integrasi data global</li>
                    <li style="margin-bottom: var(--spacing-md);">✓ Monitoring real-time 24/7</li>
                    <li style="margin-bottom: var(--spacing-md);">✓ Analisis risiko akurat</li>
                    <li style="margin-bottom: var(--spacing-md);">✓ Visualisasi interaktif</li>
                    <li>✓ Mendukung keputusan bisnis</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- ========== 9. CALL TO ACTION ========== --}}
    <section style="padding: var(--spacing-2xl) 0; border-top: 1px solid var(--border-light);">
        <div class="dr-card" style="background: linear-gradient(135deg, var(--primary-yellow-light) 0%, #FEF7E0 100%); border: 2px solid var(--primary-yellow); padding: var(--spacing-2xl);">
            <div class="text-center">
                <h2 style="color: var(--text-dark); margin-bottom: var(--spacing-lg);">
                    Siap Memulai Monitoring Risiko Global?
                </h2>
                <p style="color: var(--text-muted); font-size: 1.125rem; margin-bottom: var(--spacing-2xl); max-width: 500px; margin-left: auto; margin-right: auto;">
                    Bergabunglah dengan ribuan perusahaan yang telah mempercayai DaisyRisk.
                </p>

                <div style="display: flex; justify-content: center; gap: var(--spacing-lg); flex-wrap: wrap;">
                    <a href="{{ route('login') }}" class="dr-btn dr-btn-primary dr-btn-lg" style="background: var(--primary-orange);">
                        🔐 Masuk
                    </a>
                    <a href="{{ route('user.dashboard') }}" class="dr-btn dr-btn-secondary dr-btn-lg">
                        📊 Jelajahi Dashboard
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== 10. FOOTER ========== --}}
    <footer style="padding: var(--spacing-2xl) 0; border-top: 1px solid var(--border-light); margin-top: var(--spacing-2xl);">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-lg); margin-bottom: var(--spacing-2xl);">
            <div>
                <h4 style="margin-bottom: var(--spacing-lg);">🌼 DaisyRisk</h4>
                <p class="text-muted" style="font-size: 0.875rem;">Global Supply Chain Intelligence</p>
            </div>

            <div>
                <h4 style="margin-bottom: var(--spacing-lg);">Platform</h4>
                <ul style="list-style: none;">
                    <li style="margin-bottom: var(--spacing-sm);"><a href="{{ route('welcome') }}" class="text-muted">Home</a></li>
                    <li style="margin-bottom: var(--spacing-sm);"><a href="{{ route('landing.about') }}" class="text-muted">About</a></li>
                    <li style="margin-bottom: var(--spacing-sm);"><a href="{{ route('landing.countries') }}" class="text-muted">Countries</a></li>
                    <li><a href="{{ route('landing.ports') }}" class="text-muted">Ports</a></li>
                </ul>
            </div>

            <div>
                <h4 style="margin-bottom: var(--spacing-lg);">Support</h4>
                <ul style="list-style: none;">
                    <li style="margin-bottom: var(--spacing-sm);"><a href="{{ route('landing.contact') }}" class="text-muted">Contact</a></li>
                    <li style="margin-bottom: var(--spacing-sm);"><a href="{{ route('info.api-docs') }}" class="text-muted">API Docs</a></li>
                    <li><a href="{{ route('info.data-sources') }}" class="text-muted">Data Sources</a></li>
                </ul>
            </div>

            <div>
                <h4 style="margin-bottom: var(--spacing-lg);">Account</h4>
                <ul style="list-style: none;">
                    <li style="margin-bottom: var(--spacing-sm);"><a href="{{ route('login') }}" class="text-muted">Login</a></li>
                    <li><a href="{{ route('register') }}" class="text-muted">Register</a></li>
                </ul>
            </div>
        </div>

        <div style="text-align: center; padding-top: var(--spacing-lg); border-top: 1px solid var(--border-light); color: var(--text-subtle); font-size: 0.875rem;">
            © 2024 DaisyRisk - Global Supply Chain Intelligence. All rights reserved.
        </div>
    </footer>

</div>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .text-center { text-align: center; }
    .text-muted { color: var(--text-muted); }
    .mb-2xl { margin-bottom: 48px; }
    .mb-lg { margin-bottom: 24px; }
    .mb-md { margin-bottom: 16px; }

    @media (max-width: 768px) {
        section { padding: 32px 0 !important; }
        h2 { font-size: 1.75rem !important; }
        h1 { font-size: 2rem !important; }
        div[style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
