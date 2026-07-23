{{-- About Platform Modal Content --}}
<div id="aboutModal" style="display: none;">
    {{-- Sticky Modal Header --}}
    <div class="enterprise-modal-header sticky top-0 z-50">
        <div class="header-background"></div>
        
        {{-- Breadcrumb --}}
        <div class="breadcrumb-container">
            <nav class="breadcrumb">
                <span class="breadcrumb-item">Beranda</span>
                <span class="breadcrumb-separator">›</span>
                <span class="breadcrumb-item active">Tentang Platform</span>
            </nav>
        </div>

        {{-- Header Content --}}
        <div class="enterprise-header-content">
            <div class="header-left">
                <div class="platform-logo">
                   
                    
                </div>
            </div>
            <div class="header-right">
                <button class="back-to-home-btn modal-close" aria-label="Kembali ke Beranda">
                    <span class="back-icon">←</span>
                    <span class="back-text">Kembali ke Beranda</span>
                </button>
            </div>
        </div>

        

    {{-- Modal Body --}}
    <div class="modal-body">
        {{-- Why DaisyRisk Section --}}
        <section class="modal-section modal-animate">
            <div class="section-header">
                <h2>🌟 Mengapa DaisyRisk?</h2>
                <p>Platform yang menggabungkan kekuatan artificial intelligence, big data, dan real-time monitoring untuk memberikan insight risiko yang mendalam dan actionable.</p>
            </div>

            <div class="features-grid">
                {{-- Real-time Intelligence --}}
                <div class="feature-card modal-animate">
                    <div class="feature-icon">⚡</div>
                    <div class="feature-content">
                        <h3>Real-time Intelligence</h3>
                        <p>Data diupdate setiap menit dari 50+ sumber global termasuk cuaca, ekonomi, geopolitik, dan kondisi pelabuhan untuk analisis yang selalu terkini.</p>
                    </div>
                </div>

                {{-- AI-Powered Analysis --}}
                <div class="feature-card modal-animate">
                    <div class="feature-icon">🤖</div>
                    <div class="feature-content">
                        <h3>AI-Powered Analysis</h3>
                        <p>Machine learning algorithms menganalisis pola risiko kompleks dan memberikan prediksi akurat untuk membantu pengambilan keputusan proaktif.</p>
                    </div>
                </div>

                {{-- Global Coverage --}}
                <div class="feature-card modal-animate">
                    <div class="feature-icon">🌍</div>
                    <div class="feature-content">
                        <h3>Global Coverage</h3>
                        <p>Monitoring 195 negara, 2000+ pelabuhan utama, dan 50+ mata uang dengan coverage geografis lengkap untuk supply chain global.</p>
                    </div>
                </div>

                {{-- Comprehensive Metrics --}}
                <div class="feature-card modal-animate">
                    <div class="feature-icon">📊</div>
                    <div class="feature-content">
                        <h3>Comprehensive Metrics</h3>
                        <p>Analisis multi-dimensional meliputi weather risk, economic stability, currency volatility, port efficiency, dan news sentiment.</p>
                    </div>
                </div>

                {{-- Interactive Visualization --}}
                <div class="feature-card modal-animate">
                    <div class="feature-icon">🗺️</div>
                    <div class="feature-content">
                        <h3>Interactive Visualization</h3>
                        <p>Peta interaktif dengan heat map, charts dinamis, dan dashboard customizable untuk memahami risiko secara visual dan intuitif.</p>
                    </div>
                </div>

                {{-- API Integration --}}
                <div class="feature-card modal-animate">
                    <div class="feature-icon">🔗</div>
                    <div class="feature-content">
                        <h3>API Integration</h3>
                        <p>RESTful API yang powerful untuk integrasi dengan sistem existing, export data, dan automation workflow bisnis Anda.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Technology Stack --}}
        <section class="modal-section modal-animate">
            <div class="section-header">
                <h2>🏗️ Technology Stack</h2>
                <p>Dibangun dengan teknologi terdepan untuk performa, skalabilitas, dan reliability enterprise-grade.</p>
            </div>

            <div class="tech-grid">
                <div class="tech-column modal-animate">
                    <h3>Backend Infrastructure</h3>
                    <div class="tech-badges">
                        <span class="tech-badge">🐘 Laravel 10</span>
                        <span class="tech-badge">🐬 MySQL 8.0</span>
                        <span class="tech-badge">📦 Redis Cache</span>
                        <span class="tech-badge">🚀 Queues & Jobs</span>
                        <span class="tech-badge">🔄 API Integrations</span>
                        <span class="tech-badge">⚡ Real-time Sync</span>
                    </div>
                </div>

                <div class="tech-column modal-animate">
                    <h3>Frontend & Visualization</h3>
                    <div class="tech-badges">
                        <span class="tech-badge">🎯 Blade Templates</span>
                        <span class="tech-badge">🎨 TailwindCSS</span>
                        <span class="tech-badge">🗺️ LeafletJS</span>
                        <span class="tech-badge">📊 Chart.js</span>
                        <span class="tech-badge">⚡ Alpine.js</span>
                        <span class="tech-badge">📱 Responsive Design</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Data Pipeline --}}
        <section class="modal-section modal-animate">
            <div class="section-header">
                <h2>🔄 Data Pipeline</h2>
                <p>Proses otomatis yang mengubah raw data menjadi actionable intelligence dalam hitungan menit.</p>
            </div>

            <div class="pipeline-steps">
                <div class="pipeline-step modal-animate">
                    <div class="step-icon">📡</div>
                    <div class="step-content">
                        <h4>Data Collection</h4>
                        <p>Automated polling dari 50+ APIs setiap 1-5 menit dengan retry logic dan error handling.</p>
                    </div>
                </div>

                <div class="pipeline-step modal-animate">
                    <div class="step-icon">🔍</div>
                    <div class="step-content">
                        <h4>Validation & Cleaning</h4>
                        <p>Data quality checks, outlier detection, dan normalization untuk memastikan akurasi data.</p>
                    </div>
                </div>

                <div class="pipeline-step modal-animate">
                    <div class="step-icon">⚙️</div>
                    <div class="step-content">
                        <h4>Risk Calculation</h4>
                        <p>Machine learning algorithms menghitung composite risk scores berdasarkan weighted factors.</p>
                    </div>
                </div>

                <div class="pipeline-step modal-animate">
                    <div class="step-icon">📊</div>
                    <div class="step-content">
                        <h4>Dashboard Updates</h4>
                        <p>Real-time updates ke dashboard dengan caching layer untuk performa optimal.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Statistics --}}
        <section class="modal-section modal-animate">
            <div class="section-header">
                <h2>📈 Platform dalam Angka</h2>
                <p>Kepercayaan dari ribuan pengguna global untuk analisis supply chain intelligence.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card modal-animate">
                    <div class="stat-number">195</div>
                    <div class="stat-label">Negara Terpantau</div>
                </div>
                <div class="stat-card modal-animate">
                    <div class="stat-number">2K+</div>
                    <div class="stat-label">Pelabuhan Global</div>
                </div>
                <div class="stat-card modal-animate">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Data Sources</div>
                </div>
                <div class="stat-card modal-animate">
                    <div class="stat-number">99.9%</div>
                    <div class="stat-label">Uptime Reliability</div>
                </div>
            </div>
        </section>
    </div>

    {{-- Modal Footer --}}
    <div class="modal-footer modal-animate">
        <div class="cta-section">
            <h3>Siap Mengoptimalkan Supply Chain Anda?</h3>
            <p>Bergabunglah dengan ribuan perusahaan global yang mempercayai Daisy Risk untuk intelligence supply chain mereka.</p>
            <div class="cta-buttons">
                <a href="/login" class="modal-btn modal-btn-primary">
                    <span>🚀</span>
                    Mulai Sekarang
                </a>
                <a href="/public" class="modal-btn modal-btn-secondary">
                    <span>📊</span>
                    Lihat Dashboard Live
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Enterprise Modal Styles - Updated for DaisyRisk Theme */

/* Enterprise Header */
.enterprise-modal-header {
    position: sticky;
    top: 0;
    z-index: 50;
    background: linear-gradient(135deg, #FFD54F 0%, #FFC107 50%, #FF8F00 100%);
    border-bottom: 1px solid rgba(255, 193, 7, 0.3);
    overflow: hidden;
}

.header-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.breadcrumb-container {
    padding: 12px 32px 0;
    position: relative;
    z-index: 10;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: rgba(0, 0, 0, 0.7);
}

.breadcrumb-item {
    font-weight: 500;
}

.breadcrumb-item.active {
    color: #1F2937;
    font-weight: 600;
}

.breadcrumb-separator {
    color: rgba(0, 0, 0, 0.5);
    font-weight: 300;
}

.enterprise-header-content {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 24px 32px;
    position: relative;
    z-index: 10;
}

.platform-logo {
    display: flex;
    align-items: center;
    gap: 20px;
}

.logo-icon {
    font-size: 4rem;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
}

.enterprise-title {
    font-size: 3rem;
    font-weight: 900;
    color: #1F2937;
    margin: 0;
    letter-spacing: -0.02em;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.enterprise-subtitle {
    font-size: 1.25rem;
    color: #4B5563;
    margin: 4px 0 0 0;
    font-weight: 500;
}

.back-to-home-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    background: rgba(31, 41, 55, 0.9);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    backdrop-filter: blur(8px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.back-to-home-btn:hover {
    background: #1F2937;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.back-icon {
    font-size: 16px;
    font-weight: 700;
}

.platform-overview {
    padding: 32px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-top: 1px solid rgba(255, 255, 255, 0.5);
}

.overview-description {
    font-size: 1.125rem;
    color: #374151;
    line-height: 1.7;
    margin-bottom: 24px;
    max-width: 800px;
    text-align: center;
    margin-left: auto;
    margin-right: auto;
}

.data-sources {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
}

.source-badge {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    background: white;
    border: 2px solid #FFD54F;
    border-radius: 16px;
    font-weight: 600;
    font-size: 14px;
    color: #1F2937;
    box-shadow: 0 4px 12px rgba(255, 213, 79, 0.2);
    transition: all 0.3s;
}

.source-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 213, 79, 0.3);
    border-color: #FFC107;
}

.badge-icon {
    font-size: 18px;
}

/* Original Modal Styles */
.modal-header {
    background: linear-gradient(135deg, #FFF4BF, #F4B400);
    padding: 2rem;
    border-bottom: 1px solid #F6D365;
}

.modal-header-content {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.logo-container {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.logo-text h1 {
    font-size: 2.5rem;
    font-weight: 800;
    color: #1F2937;
    margin: 0;
}

.logo-text h1 span {
    color: #F4B400;
}

.logo-text p {
    font-size: 1rem;
    color: #6B7280;
    margin: 0;
}

.modal-close {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: #6B7280;
    transition: all 0.2s;
    flex-shrink: 0;
}

.modal-close:hover {
    background: white;
    color: #374151;
    transform: scale(1.1);
}

.modal-description {
    font-size: 1.125rem;
    color: #374151;
    line-height: 1.6;
    max-width: 800px;
}

.modal-body {
    padding: 2rem;
    max-height: 60vh;
    overflow-y: auto;
}

.modal-section {
    margin-bottom: 3rem;
}

.section-header {
    text-align: center;
    margin-bottom: 2rem;
}

.section-header h2 {
    font-size: 2rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 0.5rem;
}

.section-header p {
    font-size: 1.125rem;
    color: #6B7280;
    max-width: 600px;
    margin: 0 auto;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 1.5rem;
}

.feature-card {
    background: white;
    border-radius: 20px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 2px solid #FFD54F;
    transition: all 0.3s;
}

.feature-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(255, 213, 79, 0.25);
    border-color: #FFC107;
}

.feature-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.feature-content h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 0.5rem;
}

.feature-content p {
    color: #6B7280;
    line-height: 1.6;
}

.tech-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.tech-column h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 1rem;
}

.tech-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.tech-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: linear-gradient(45deg, #f1f5f9, #e2e8f0);
    border: 1px solid #FFD54F;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
    color: #374151;
}

.pipeline-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}

.pipeline-step {
    display: flex;
    gap: 1rem;
    padding: 1.5rem;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border-left: 4px solid #FFD54F;
}

.step-icon {
    font-size: 2rem;
    flex-shrink: 0;
}

.step-content h4 {
    font-size: 1.125rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 0.5rem;
}

.step-content p {
    color: #6B7280;
    font-size: 0.875rem;
    line-height: 1.5;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
}

.stat-card {
    text-align: center;
    padding: 2rem;
    background: white;
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 2px solid #FFD54F;
    transition: all 0.3s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(255, 213, 79, 0.2);
}

.stat-number {
    font-size: 3rem;
    font-weight: 800;
    background: linear-gradient(45deg, #FFD54F, #FFC107);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.5rem;
}

.stat-label {
    color: #6B7280;
    font-weight: 600;
}

.modal-footer {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    padding: 2rem;
    border-top: 1px solid #FFD54F;
}

.cta-section {
    text-align: center;
}

.cta-section h3 {
    font-size: 1.875rem;
    font-weight: 700;
    color: #1F2937;
    margin-bottom: 0.5rem;
}

.cta-section p {
    color: #6B7280;
    font-size: 1.125rem;
    margin-bottom: 2rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.modal-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    font-size: 0.875rem;
}

.modal-btn-primary {
    background: linear-gradient(135deg, #FFD54F, #FFC107);
    color: #1F2937;
    border: 2px solid transparent;
}

.modal-btn-primary:hover {
    background: linear-gradient(135deg, #FFC107, #FF8F00);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
}

.modal-btn-secondary {
    background: #1F2937;
    color: white;
    border: 2px solid #374151;
}

.modal-btn-secondary:hover {
    background: #111827;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(31, 41, 55, 0.3);
}

/* Responsive Design */
@media (max-width: 1024px) {
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .tech-grid {
        grid-template-columns: 1fr;
    }
    
    .enterprise-title {
        font-size: 2.5rem;
    }
    
    .platform-overview {
        padding: 24px;
    }
}

@media (max-width: 768px) {
    .enterprise-modal-header .breadcrumb-container,
    .enterprise-header-content,
    .platform-overview,
    .modal-body,
    .modal-footer {
        padding-left: 20px;
        padding-right: 20px;
    }
    
    .enterprise-header-content {
        flex-direction: column;
        gap: 20px;
        text-align: center;
        padding: 20px;
    }
    
    .platform-logo {
        flex-direction: column;
        gap: 12px;
    }
    
    .enterprise-title {
        font-size: 2rem;
    }
    
    .enterprise-subtitle {
        font-size: 1rem;
    }
    
    .features-grid,
    .pipeline-steps,
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .data-sources {
        gap: 12px;
    }
    
    .source-badge {
        padding: 10px 16px;
        font-size: 13px;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .modal-btn {
        width: 100%;
        max-width: 280px;
        justify-content: center;
    }
}
</style>