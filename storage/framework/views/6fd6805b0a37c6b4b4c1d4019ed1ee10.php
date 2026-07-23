<!DOCTYPE html>
<html lang="en" id="htmlRoot">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DaisyRisk - Global Supply Chain Risk Intelligence</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 -->
    <link href="<?php echo e(asset('landing-page/css/bootstrap.min.css')); ?>" rel="stylesheet"/>
    <!-- AOS Animate on Scroll -->
    <link href="<?php echo e(asset('landing-page/css/aos.css')); ?>" rel="stylesheet"/>
    <!-- Swiper -->
    <link href="<?php echo e(asset('landing-page/css/swiper-bundle.min.css')); ?>" rel="stylesheet"/>
    <!-- all min css -->
    <link rel="stylesheet" href="<?php echo e(asset('landing-page/css/all.min.css')); ?>"/>
    <!-- magnific CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('landing-page/css/magnific-popup.css')); ?>"/>
    <!-- Style CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('landing-page/css/style.css')); ?>" />
    <!-- DaisyRisk Custom Theme -->
    <link rel="stylesheet" href="<?php echo e(asset('css/daisyrisk-landing.css')); ?>" />
    
    <style>
        :root {
            /* DaisyRisk Theme Colors */
            --primary-yellow: #F4D03F;
            --primary-orange: #F8B84E;
            --primary-green: #7FB069;
            --accent-daisy: #FEF7E0;
            --text-dark: #2C3E50;
            --text-navy: #34495E;
            --text-gray: #6B7280;
            --bg-cream: #FFFEF9;
            --bg-light: #FDFCF9;
            --border-light: #E8E5D8;
            
            /* Override template colors */
            --pur: #F8B84E;
            --tx: #2C3E50;
            --tx2: #6B7280;
            --tx3: #9CA3AF;
            --bg: #FFFFFF;
            --bg2: #FFFEF9;
            --bg3: #FEF7E0;
            --sf: #FFFFFF;
            --bd: #E8E5D8;
            --bd2: #E8E5D8;
            --grad: linear-gradient(135deg, #F4D03F 0%, #F8B84E 100%);
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
            background: linear-gradient(135deg, #FFFFFF 0%, #FFFEF9 50%, #FEF7E0 100%);
        }
        
        .bgrd {
            background: linear-gradient(135deg, #F4D03F 0%, #F8B84E 100%) !important;
            border-color: #F4D03F !important;
            color: #2C3E50 !important;
        }
        
        .bgrd:hover {
            background: linear-gradient(135deg, #F8B84E 0%, #F4D03F 100%) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(244, 208, 63, 0.3);
        }
        
        .gt {
            background: linear-gradient(135deg, #F4D03F 0%, #F8B84E 50%, #7FB069 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Daisy Flower Background */
        body::before {
            content: '🌼';
            position: fixed;
            font-size: 25rem;
            opacity: 0.03;
            top: 10%;
            right: -10%;
            z-index: 0;
            pointer-events: none;
            transform: rotate(-15deg);
        }
        
        body::after {
            content: '🌻';
            position: fixed;
            font-size: 20rem;
            opacity: 0.03;
            bottom: 5%;
            left: -8%;
            z-index: 0;
            pointer-events: none;
            transform: rotate(25deg);
        }
        
        .logo-i {
            background: linear-gradient(135deg, #F4D03F 0%, #F8B84E 100%);
            color: #2C3E50;
        }
        
        .hbadge {
            background: rgba(254, 247, 224, 0.8);
            border: 1px solid rgba(248, 184, 78, 0.2);
            color: #F8B84E;
        }
        
        .bdot {
            background: #7FB069;
            box-shadow: 0 0 8px #7FB069;
        }
        
        #landing {
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>
    <!-- ======================== LANDING PAGE ======================== -->
    <div id="landing">
        <!-- NAVBAR -->
        <nav id="nbar" class="navbar-daisy">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <a href="<?php echo e(route('welcome')); ?>" class="d-flex align-items-center gap-2" style="font-size:1.2rem;font-weight:700;color:var(--tx);text-decoration:none">
                        <div class="logo-i" style="font-size:1.4rem">🌼</div>
                        <span>Daisy<span style="color:#F8B84E">Risk</span></span>
                    </a>
                    <div class="d-none d-lg-flex align-items-center gap-1 mx-auto">
                        <a href="<?php echo e(route('welcome')); ?>" class="nav-link-daisy active">Beranda</a>
                        <a href="<?php echo e(route('landing.about')); ?>" class="nav-link-daisy">Tentang Platform</a>
                        <a href="<?php echo e(route('landing.countries')); ?>" class="nav-link-daisy">Countries</a>
                        <a href="<?php echo e(route('landing.ports')); ?>" class="nav-link-daisy">Ports</a>
                        <a href="#contact" class="nav-link-daisy" onclick="smoothScrollTo('contact', event)">Contact</a>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="boc d-flex align-items-center justify-content-center" id="thbtn" style="width:38px;height:38px;padding:0;border-radius:12px" aria-label="Toggle theme">
                            <i class="fa-solid fa-sun" id="suni" style="display:none"></i>
                            <i class="fa-solid fa-moon" id="mooni"></i>
                        </button>
                        <button class="boc px-3 py-2 d-none d-sm-flex align-items-center gap-1" data-bs-toggle="offcanvas" data-bs-target="#loginOffcanvas">
                            <i class="fa-regular fa-user fa-sm"></i> Login
                        </button>
                        <button class="boc d-lg-none px-2 py-2" id="mbtog" style="border-radius:10px">
                            <i class="fa-solid fa-bars" id="barIcon"></i>
                            <i class="fa-solid fa-xmark" id="xIcon" style="display:none"></i>
                        </button>
                    </div>
                </div>
            </div>
        </nav>
        <div id="mbmenu">
            <a href="<?php echo e(route('welcome')); ?>" class="nav-link d-block py-3 border-bottom" style="border-color:var(--bd)!important">Beranda</a>
            <a href="<?php echo e(route('landing.about')); ?>" class="nav-link d-block py-3 border-bottom" style="border-color:var(--bd)!important">Tentang Platform</a>
            <a href="<?php echo e(route('landing.countries')); ?>" class="nav-link d-block py-3 border-bottom" style="border-color:var(--bd)!important">Countries</a>
            <a href="<?php echo e(route('landing.ports')); ?>" class="nav-link d-block py-3 border-bottom" style="border-color:var(--bd)!important">Ports</a>
            <a href="#contact" class="nav-link d-block py-3" onclick="smoothScrollTo('contact', event)">Contact</a>
            <div class="d-flex gap-2 mt-3">
                <button class="boc flex-fill py-2 btn" data-bs-toggle="offcanvas" data-bs-target="#loginOffcanvas">Login</button>
                <button class="bgrd flex-fill py-2 btn" data-bs-toggle="offcanvas" data-bs-target="#loginOffcanvas" onclick="switchToRegister()">Daftar</button>
            </div>
        </div>
        <!-- HERO -->
        <section id="hero">
            <div class="aur aur-a" style="top:-80px;left:-120px"></div>
            <div class="aur aur-b" style="top:180px;right:-180px"></div>
            <div class="aur aur-a" style="bottom:-80px;left:45%;transform:translateX(-50%);opacity:.4"></div>
            <div class="container position-relative" style="z-index:2">
                <div class="text-center">
                    <div class="afu" style="animation-delay:.05s"><span class="hbadge"><span class="bdot"></span>🌍 Real-time Supply Chain Risk Intelligence</span></div>
                    <h1 class="h1 afu" style="animation-delay:.12s">Pantau Risiko Global<br>dengan <span class="gt">Kecerdasan AI</span></h1>
                    <p class="mx-auto afu" style="max-width:580px;font-size:clamp(.95rem,1.8vw,1.2rem);color:var(--tx2);margin-bottom:36px;animation-delay:.2s">Lacak risiko rantai pasok di seluruh negara dan pelabuhan dengan data real-time, pemantauan cuaca, dan skor risiko cerdas – semua dalam satu platform.</p>
                    <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap afu" style="animation-delay:.28s">
                        <a href="<?php echo e(route('register')); ?>" class="bgrd btn px-4 py-3 fs-6">🚀 Mulai Gratis Sekarang</a>
                        <a href="<?php echo e(route('user.dashboard')); ?>" class="boc btn px-4 py-3 fs-6"><i class="fa-solid fa-gauge-high me-2" style="color:#F8B84E"></i>Lihat Dashboard</a>
                    </div>
                    <div class="mt-5 afu" style="animation-delay:.4s">
                        <p style="font-size:.71rem;color:var(--tx3);text-transform:uppercase;letter-spacing:.12em;margin-bottom:14px">🌼 Dipercaya oleh profesional supply chain</p>
                        <div class="d-flex align-items-center justify-content-center gap-4 flex-wrap">
                            <span class="tlog">Logistik</span><span class="tlog">Manufaktur</span><span class="tlog">Retail</span><span class="tlog">Transportasi</span><span class="tlog">E-commerce</span>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center mt-5">
                    <div class="col-lg-11 adi">
                        <div class="dwrap">
                            <div class="dtbar"><span class="dd" style="background:#ff5f57"></span><span class="dd" style="background:#ffbd2e"></span><span class="dd" style="background:#28c840"></span><span class="ms-auto me-auto" style="font-size:.76rem;color:var(--tx3)">🌼 DaisyRisk Dashboard - Global Supply Chain</span></div>
                            <div class="dgrid">
                                <div class="dside">
                                    <div style="font-size:.64rem;text-transform:uppercase;letter-spacing:.1em;color:var(--tx3);padding:0 10px 10px;font-weight:700">📊 Ringkasan</div>
                                    <button class="dsi on"><i class="fa-solid fa-gauge-high"></i> Dashboard</button>
                                    <button class="dsi"><i class="fa-solid fa-earth-americas"></i> Negara</button>
                                    <button class="dsi"><i class="fa-solid fa-ship"></i> Pelabuhan</button>
                                    <button class="dsi"><i class="fa-solid fa-cloud-sun"></i> Cuaca</button>
                                    <button class="dsi"><i class="fa-solid fa-chart-line"></i> Analitik Risiko</button>
                                </div>
                                <div class="p-3">
                                    <div class="row g-2 mb-3">
                                        <div class="col-6 col-sm-3">
                                            <div class="stpill">
                                                <div style="font-size:1.4rem;font-weight:700" class="gt">145</div>
                                                <div style="font-size:.67rem;color:var(--tx3)">Negara Dipantau</div>
                                                <div style="font-size:.67rem;color:#7FB069;font-weight:600"><i class="fa-solid fa-caret-up me-1"></i>Real-time</div>
                                            </div>
                                        </div>
                                        <div class="col-6 col-sm-3">
                                            <div class="stpill">
                                                <div style="font-size:1.4rem;font-weight:700">1,248</div>
                                                <div style="font-size:.67rem;color:var(--tx3)">Pelabuhan Aktif</div>
                                                <div style="font-size:.67rem;color:#7FB069;font-weight:600"><i class="fa-solid fa-caret-up me-1"></i>Data Live</div>
                                            </div>
                                        </div>
                                        <div class="col-6 col-sm-3">
                                            <div class="stpill">
                                                <div style="font-size:1.4rem;font-weight:700">24/7</div>
                                                <div style="font-size:.67rem;color:var(--tx3)">Pemantauan</div>
                                                <div style="font-size:.67rem;color:#F8B84E;font-weight:600"><i class="fa-solid fa-clock me-1"></i>Selalu Aktif</div>
                                            </div>
                                        </div>
                                        <div class="col-6 col-sm-3">
                                            <div class="stpill">
                                                <div style="font-size:1.4rem;font-weight:700">98%</div>
                                                <div style="font-size:.67rem;color:var(--tx3)">Akurasi</div>
                                                <div style="font-size:.67rem;color:#7FB069;font-weight:600"><i class="fa-solid fa-check me-1"></i>Terverifikasi</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-sm-7">
                                            <div style="background:var(--bg3);border:1px solid var(--bd);border-radius:12px;padding:14px">
                                                <div style="font-size:.73rem;color:var(--tx3);margin-bottom:10px;font-weight:600"><i class="fa-solid fa-chart-bar me-1"></i>Tingkat Risiko – Tinjauan Global</div>
                                                <div style="display:flex;align-items:flex-end;gap:5px;height:76px">
                                                    <div class="bbar" style="height:35%"></div>
                                                    <div class="bbar" style="height:52%"></div>
                                                    <div class="bbar" style="height:45%"></div>
                                                    <div class="bbar" style="height:68%"></div>
                                                    <div class="bbar" style="height:53%"></div>
                                                    <div class="bbar" style="height:75%"></div>
                                                    <div class="bbar" style="height:58%"></div>
                                                </div>
                                                <div class="d-flex justify-content-between mt-2" style="font-size:.62rem;color:var(--tx3)"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
                                            </div>
                                        </div>
                                        <div class="col-sm-5">
                                            <div style="background:var(--bg3);border:1px solid var(--bd);border-radius:12px;padding:12px;height:100%;display:flex;flex-direction:column;gap:8px">
                                                <div style="font-size:.71rem;color:var(--tx3);font-weight:600"><span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:#F8B84E;box-shadow:0 0 6px #F8B84E;margin-right:6px;animation:bpls 2s infinite"></span>🌼 Pembaruan Live</div>
                                                <div class="cbbl cbai"><strong>Peringatan Cuaca:</strong> Badai terdeteksi di rute Pasifik</div>
                                                <div class="cbbl cbai"><strong>Status Pelabuhan:</strong> Shanghai - Operasi normal</div>
                                                <div style="display:flex;gap:4px;padding:8px 12px">
                                                    <div class="tdot"></div>
                                                    <div class="tdot" style="animation-delay:.15s"></div>
                                                    <div class="tdot" style="animation-delay:.3s"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- SOCIAL PROOF -->
        <section id="proof">
            <div class="container">
                <div class="row g-3 align-items-center text-center">
                    <div class="col-6 col-sm-3">
                        <div class="pnum">145+</div>
                        <div class="plbl">🌍 Negara Dilacak</div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="pnum">1,248+</div>
                        <div class="plbl">⚓ Pelabuhan Aktif</div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="pnum">24/7</div>
                        <div class="plbl">🕐 Pemantauan Real-time</div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="pnum">99.9%</div>
                        <div class="plbl">✅ Waktu Aktif</div>
                    </div>
                </div>
            </div>
        </section>
        <!-- FEATURES -->
        <section id="features" class="sp" style="background:var(--bg2)">
            <div class="container">
                <div class="text-center mb-5 rv">
                    <span class="slbl">🌼 Fitur Unggulan</span>
                    <h2 class="stitle">Semua yang Anda butuhkan untuk <span class="gt">intelijen rantai pasok</span></h2>
                    <p class="ssub mx-auto">Alat pemantauan dan penilaian risiko komprehensif untuk operasi global.</p>
                </div>
                <div class="row g-3">
                    <div class="col-md-4 rv">
                        <div class="gc p-4 h-100">
                            <div class="ftico" style="background:rgba(248,184,78,.12);color:#F8B84E"><i class="fa-solid fa-earth-americas"></i></div>
                            <h3 class="fs-5 fw-semibold mb-2">🗺️ Peta Risiko Global</h3>
                            <p style="font-size:.875rem;color:var(--tx2)">Peta interaktif menampilkan tingkat risiko real-time di berbagai negara dan pelabuhan di seluruh dunia dengan skor bertenaga AI.</p>
                            <span class="ftag" style="background:rgba(127,176,105,.12);color:#7FB069">Data Live</span>
                        </div>
                    </div>
                    <div class="col-md-4 rv" style="transition-delay:.05s">
                        <div class="gc p-4 h-100">
                            <div class="ftico" style="background:rgba(127,176,105,.12);color:#7FB069"><i class="fa-solid fa-cloud-sun"></i></div>
                            <h3 class="fs-5 fw-semibold mb-2">🌤️ Pemantauan Cuaca</h3>
                            <p style="font-size:.875rem;color:var(--tx2)">Lacak kondisi cuaca real-time di pelabuhan dan rute pelayaran penting untuk mengantisipasi gangguan.</p>
                            <span class="ftag" style="background:rgba(248,184,78,.12);color:#F8B84E">Real-time API</span>
                        </div>
                    </div>
                    <div class="col-md-4 rv" style="transition-delay:.1s">
                        <div class="gc p-4 h-100">
                            <div class="ftico" style="background:rgba(244,208,63,.12);color:#F4D03F"><i class="fa-solid fa-chart-line"></i></div>
                            <h3 class="fs-5 fw-semibold mb-2">📊 Analitik Risiko</h3>
                            <p style="font-size:.875rem;color:var(--tx2)">Skor risiko komprehensif berdasarkan cuaca, ekonomi, mata uang, dan faktor geopolitik.</p>
                            <span class="ftag" style="background:rgba(127,176,105,.12);color:#7FB069">Bertenaga AI</span>
                        </div>
                    </div>
                    <div class="col-md-4 rv" style="transition-delay:.15s">
                        <div class="gc p-4 h-100">
                            <div class="ftico" style="background:rgba(248,184,78,.12);color:#F8B84E"><i class="fa-solid fa-ship"></i></div>
                            <h3 class="fs-5 fw-semibold mb-2">⚓ Intelijen Pelabuhan</h3>
                            <p style="font-size:.875rem;color:var(--tx2)">Pantau status pelabuhan, kapasitas, dan kondisi operasional di lebih dari 1.248+ pelabuhan besar secara global.</p>
                            <span class="ftag" style="background:rgba(244,208,63,.12);color:#F4D03F">1,248+ pelabuhan</span>
                        </div>
                    </div>
                    <div class="col-md-4 rv" style="transition-delay:.2s">
                        <div class="gc p-4 h-100">
                            <div class="ftico" style="background:rgba(127,176,105,.12);color:#7FB069"><i class="fa-solid fa-money-bill-trend-up"></i></div>
                            <h3 class="fs-5 fw-semibold mb-2">💹 Data Ekonomi</h3>
                            <p style="font-size:.875rem;color:var(--tx2)">Lacak indikator ekonomi, tingkat inflasi, dan nilai tukar mata uang yang berdampak pada rantai pasok.</p>
                            <span class="ftag" style="background:rgba(248,184,78,.12);color:#F8B84E">Kurs Live</span>
                        </div>
                    </div>
                    <div class="col-md-4 rv" style="transition-delay:.25s">
                        <div class="gc p-4 h-100">
                            <div class="ftico" style="background:rgba(244,208,63,.12);color:#F4D03F"><i class="fa-solid fa-bell"></i></div>
                            <h3 class="fs-5 fw-semibold mb-2">🔔 Sistem Peringatan</h3>
                            <p style="font-size:.875rem;color:var(--tx2)">Terima notifikasi instan tentang perubahan kritis di negara, pelabuhan, atau tingkat risiko yang dipantau.</p>
                            <span class="ftag" style="background:rgba(127,176,105,.12);color:#7FB069">Peringatan Instan</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- HOW IT WORKS -->
        <section id="how" class="sp" style="background:var(--bg3)">
            <div class="container">
                <div class="text-center mb-5 rv">
                    <span class="slbl">🌼 Cara Kerja</span>
                    <h2 class="stitle">Mulai pemantauan dalam <span class="gt">3 langkah sederhana</span></h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-4 rv">
                        <div class="gc p-4 h-100 text-center">
                            <div class="hnum" style="background:linear-gradient(135deg, #F4D03F 0%, #F8B84E 100%);color:#2C3E50">1</div>
                            <h3 class="fs-5 fw-semibold mb-2">✍️ Buat Akun</h3>
                            <p style="font-size:.875rem;color:var(--tx2)">Daftar gratis dan dapatkan akses instan ke platform intelijen risiko global.</p>
                        </div>
                    </div>
                    <div class="col-md-4 rv" style="transition-delay:.1s">
                        <div class="gc p-4 h-100 text-center">
                            <div class="hnum" style="background:linear-gradient(135deg, #F8B84E 0%, #7FB069 100%);color:#2C3E50">2</div>
                            <h3 class="fs-5 fw-semibold mb-2">🌍 Pilih Wilayah</h3>
                            <p style="font-size:.875rem;color:var(--tx2)">Pilih negara dan pelabuhan yang penting untuk rantai pasok Anda untuk pemantauan personal.</p>
                        </div>
                    </div>
                    <div class="col-md-4 rv" style="transition-delay:.2s">
                        <div class="gc p-4 h-100 text-center">
                            <div class="hnum" style="background:linear-gradient(135deg, #7FB069 0%, #F4D03F 100%);color:#2C3E50">3</div>
                            <h3 class="fs-5 fw-semibold mb-2">📊 Pantau & Bertindak</h3>
                            <p style="font-size:.875rem;color:var(--tx2)">Lacak risiko real-time, terima peringatan, dan buat keputusan berdasarkan informasi untuk melindungi operasi Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- INTEGRATIONS -->
        <section id="integrations" class="sp position-relative">
            <div class="aur aur-b" style="top:50%;right:-200px;transform:translateY(-50%)"></div>
            <div class="container position-relative" style="z-index:1">
                <div class="text-center mb-5 rv">
                    <span class="slbl">Data Sources</span>
                    <h2 class="stitle">Powered by <span class="gt">reliable data</span></h2>
                    <p class="ssub mx-auto">We integrate with trusted global data sources for accurate, real-time intelligence.</p>
                </div>
                <div class="row g-3 justify-content-center rv">
                    <div class="col-6 col-md-4">
                        <div class="gc p-4 text-center h-100">
                            <div style="width:52px;height:52px;border-radius:14px;background:rgba(59,130,246,.12);display:flex;align-items-center;justify-content:center;margin:0 auto 14px"><i class="fa-solid fa-cloud-sun fa-xl" style="color:#60a5fa"></i></div>
                            <div class="fw-semibold mb-1">Open-Meteo</div>
                            <div style="font-size:.78rem;color:var(--tx3);margin-bottom:8px">Real-time weather data API</div>
                            <span class="ftag"><i class="fa-solid fa-check me-1"></i>Connected</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="gc p-4 text-center h-100">
                            <div style="width:52px;height:52px;border-radius:14px;background:rgba(52,211,153,.12);display:flex;align-items:center;justify-content:center;margin:0 auto 14px"><i class="fa-solid fa-earth-americas fa-xl" style="color:#34d399"></i></div>
                            <div class="fw-semibold mb-1">REST Countries</div>
                            <div style="font-size:.78rem;color:var(--tx3);margin-bottom:8px">Country data & statistics</div>
                            <span class="ftag"><i class="fa-solid fa-check me-1"></i>Connected</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="gc p-4 text-center h-100">
                            <div style="width:52px;height:52px;border-radius:14px;background:rgba(245,158,11,.12);display:flex;align-items-center;justify-content:center;margin:0 auto 14px"><i class="fa-solid fa-money-bill-wave fa-xl" style="color:#fbbf24"></i></div>
                            <div class="fw-semibold mb-1">Exchange Rate API</div>
                            <div style="font-size:.78rem;color:var(--tx3);margin-bottom:8px">Live currency exchange rates</div>
                            <span class="ftag"><i class="fa-solid fa-check me-1"></i>Connected</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
       
        <!-- CONTACT -->
        <section id="contact">
            <div class="container">

                
                <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="700">
                    <div class="contact-badge">🌼 Hubungi Kami</div>
                    <h2 class="contact-title">Mari Terhubung dengan<br><span class="gt">Tim DaisyRisk</span></h2>
                    <p class="contact-desc mx-auto">Kami siap membantu Anda mengenai platform DaisyRisk, data supply chain global, integrasi API, kerja sama penelitian, maupun pertanyaan teknis lainnya.</p>
                </div>

                <div class="row g-4 align-items-start">

                    
                    <div class="col-lg-5 col-md-5">
                        <div class="contact-info-cards">

                            
                            <div class="contact-info-card" data-aos="fade-up" data-aos-duration="700" data-aos-delay="0">
                                <div class="contact-info-icon">📧</div>
                                <div class="contact-info-content">
                                    <div class="contact-info-label">Email</div>
                                    <div class="contact-info-value">support@daisyrisk.com</div>
                                    <div class="contact-info-sub">Respon maksimal 24 jam</div>
                                </div>
                            </div>

                            
                            <div class="contact-info-card" data-aos="fade-up" data-aos-duration="700" data-aos-delay="80">
                                <div class="contact-info-icon">📞</div>
                                <div class="contact-info-content">
                                    <div class="contact-info-label">Telepon</div>
                                    <div class="contact-info-value">+62 812-3456-7890</div>
                                    <div class="contact-info-sub">Jam kerja: 08.00 – 17.00 WIB</div>
                                </div>
                            </div>

                            
                            <div class="contact-info-card" data-aos="fade-up" data-aos-duration="700" data-aos-delay="160">
                                <div class="contact-info-icon">📍</div>
                                <div class="contact-info-content">
                                    <div class="contact-info-label">Alamat</div>
                                    <div class="contact-info-value">Laboratorium Sistem Informasi</div>
                                    <div class="contact-info-sub">Universitas ...<br>Indonesia</div>
                                </div>
                            </div>

                            
                            <div class="contact-info-card" data-aos="fade-up" data-aos-duration="700" data-aos-delay="240">
                                <div class="contact-info-icon">🌐</div>
                                <div class="contact-info-content">
                                    <div class="contact-info-label">Website</div>
                                    <div class="contact-info-value">www.daisyrisk.com</div>
                                </div>
                            </div>

                            
                            <div class="contact-info-card" data-aos="fade-up" data-aos-duration="700" data-aos-delay="320">
                                <div class="contact-info-icon">🕒</div>
                                <div class="contact-info-content">
                                    <div class="contact-info-label">Jam Operasional</div>
                                    <div class="contact-info-value">Senin – Jumat</div>
                                    <div class="contact-info-sub">08.00 – 17.00 WIB</div>
                                </div>
                            </div>

                        </div>

                        
                        <div class="contact-social-wrap mt-3" data-aos="fade-up" data-aos-duration="700" data-aos-delay="400">
                            <div class="contact-social-label">Temukan kami di</div>
                            <div class="contact-social-links">
                                <a href="https://github.com" target="_blank" rel="noopener" class="contact-social-link" aria-label="GitHub" title="GitHub">
                                    <i class="fa-brands fa-github"></i>
                                </a>
                                <a href="https://linkedin.com" target="_blank" rel="noopener" class="contact-social-link" aria-label="LinkedIn" title="LinkedIn">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                </a>
                                <a href="https://instagram.com" target="_blank" rel="noopener" class="contact-social-link" aria-label="Instagram" title="Instagram">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                                <a href="mailto:support@daisyrisk.com" class="contact-social-link" aria-label="Email" title="Email">
                                    <i class="fa-regular fa-envelope"></i>
                                </a>
                                <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="contact-social-link" aria-label="WhatsApp" title="WhatsApp">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    
                    <div class="col-lg-7 col-md-7">
                        <div class="contact-form-card" data-aos="fade-up" data-aos-duration="700" data-aos-delay="100">

                            <h3 class="contact-form-title">✉️ Kirim Pesan</h3>
                            <p class="contact-form-subtitle">Silakan isi formulir berikut dan kami akan segera menghubungi Anda.</p>

                            
                            <?php if(session('success')): ?>
                                <div class="contact-success-alert" role="alert" id="contactSuccessAlert">
                                    <div class="contact-success-icon">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                    <div class="contact-success-text">
                                        <strong>Pesan Terkirim! 🌼</strong>
                                        <p><?php echo e(session('success')); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <form action="<?php echo e(route('landing.contact.store')); ?>" method="POST" id="contactForm" novalidate>
                                <?php echo csrf_field(); ?>

                                
                                <div class="cf-row">
                                    <div class="cf-group">
                                        <label for="contact_name" class="cf-label">
                                            Nama Lengkap <span class="cf-required">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            id="contact_name"
                                            name="name"
                                            class="cf-input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            placeholder="John Doe"
                                            value="<?php echo e(old('name')); ?>"
                                            required
                                            aria-required="true"
                                        >
                                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="cf-error"><i class="fa-solid fa-circle-exclamation fa-xs"></i> <?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="cf-group">
                                        <label for="contact_email" class="cf-label">
                                            Email <span class="cf-required">*</span>
                                        </label>
                                        <input
                                            type="email"
                                            id="contact_email"
                                            name="email"
                                            class="cf-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            placeholder="nama@perusahaan.com"
                                            value="<?php echo e(old('email')); ?>"
                                            required
                                            aria-required="true"
                                        >
                                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="cf-error"><i class="fa-solid fa-circle-exclamation fa-xs"></i> <?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>

                                
                                <div class="cf-row">
                                    <div class="cf-group">
                                        <label for="contact_company" class="cf-label">Perusahaan / Institusi</label>
                                        <input
                                            type="text"
                                            id="contact_company"
                                            name="company"
                                            class="cf-input <?php $__errorArgs = ['company'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            placeholder="Nama perusahaan (opsional)"
                                            value="<?php echo e(old('company')); ?>"
                                        >
                                        <?php $__errorArgs = ['company'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="cf-error"><i class="fa-solid fa-circle-exclamation fa-xs"></i> <?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                    <div class="cf-group">
                                        <label for="contact_category" class="cf-label">
                                            Kategori <span class="cf-required">*</span>
                                        </label>
                                        <select
                                            id="contact_category"
                                            name="category"
                                            class="cf-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            required
                                            aria-required="true"
                                        >
                                            <option value="" disabled <?php echo e(old('category') ? '' : 'selected'); ?>>Pilih kategori...</option>
                                            <option value="platform"  <?php echo e(old('category') == 'platform'  ? 'selected' : ''); ?>>Pertanyaan Platform</option>
                                            <option value="api"       <?php echo e(old('category') == 'api'       ? 'selected' : ''); ?>>Integrasi API</option>
                                            <option value="data"      <?php echo e(old('category') == 'data'      ? 'selected' : ''); ?>>Data Supply Chain</option>
                                            <option value="kerjasama" <?php echo e(old('category') == 'kerjasama' ? 'selected' : ''); ?>>Kerja Sama</option>
                                            <option value="bug"       <?php echo e(old('category') == 'bug'       ? 'selected' : ''); ?>>Bug Report</option>
                                            <option value="saran"     <?php echo e(old('category') == 'saran'     ? 'selected' : ''); ?>>Saran</option>
                                            <option value="lainnya"   <?php echo e(old('category') == 'lainnya'   ? 'selected' : ''); ?>>Lainnya</option>
                                        </select>
                                        <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="cf-error"><i class="fa-solid fa-circle-exclamation fa-xs"></i> <?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>

                                
                                <div class="cf-group">
                                    <label for="contact_subject" class="cf-label">
                                        Subjek <span class="cf-required">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="contact_subject"
                                        name="subject"
                                        class="cf-input <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        placeholder="Tulis subjek pesan Anda"
                                        value="<?php echo e(old('subject')); ?>"
                                        required
                                        aria-required="true"
                                    >
                                    <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="cf-error"><i class="fa-solid fa-circle-exclamation fa-xs"></i> <?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                
                                <div class="cf-group">
                                    <label for="contact_message" class="cf-label">
                                        Pesan <span class="cf-required">*</span>
                                    </label>
                                    <textarea
                                        id="contact_message"
                                        name="message"
                                        class="cf-textarea <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        placeholder="Jelaskan kebutuhan atau pertanyaan Anda secara detail."
                                        required
                                        aria-required="true"
                                    ><?php echo e(old('message')); ?></textarea>
                                    <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="cf-error"><i class="fa-solid fa-circle-exclamation fa-xs"></i> <?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                
                                <button type="submit" class="contact-submit-btn" id="contactSubmitBtn">
                                    <i class="fa-regular fa-envelope"></i>
                                    Kirim Pesan
                                </button>

                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- FOOTER -->
        <footer id="foot">
            <div class="container">
                <div class="row g-5 mb-5">
                    <div class="col-lg-4">
                        <a class="d-flex align-items-center gap-2 mb-3" href="<?php echo e(route('welcome')); ?>" style="font-size:1.15rem;font-weight:700;color:var(--tx)">
                            <div class="logo-i" style="font-size:1.2rem">🌼</div>
                            Daisy<span style="color:#F8B84E">Risk</span>
                        </a>
                        <p style="font-size:.875rem;color:var(--tx3);line-height:1.65;max-width:280px">Platform intelijen risiko rantai pasok real-time untuk operasi global.</p>
                    </div>
                    <div class="col-6 col-md-2 fcol">
                        <h5>Produk</h5>
                        <a href="#features">Fitur</a>
                        <a href="<?php echo e(route('user.dashboard')); ?>">Dashboard</a>
                        <a href="<?php echo e(route('landing.countries')); ?>">Negara</a>
                        <a href="<?php echo e(route('landing.ports')); ?>">Pelabuhan</a>
                    </div>
                    <div class="col-6 col-md-2 fcol">
                        <h5>Perusahaan</h5>
                        <a href="<?php echo e(route('landing.about')); ?>">Tentang</a>
                        <a href="#contact" onclick="smoothScrollTo('contact', event)">Kontak</a>
                    </div>
                    <div class="col-6 col-md-2 fcol">
                        <h5>Akun</h5>
                        <a href="<?php echo e(route('login')); ?>">Masuk</a>
                        <a href="<?php echo e(route('register')); ?>">Daftar</a>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pt-4" style="border-top:1px solid var(--bd)">
                    <p style="font-size:.8rem;color:var(--tx3);margin:0">© <?php echo e(date('Y')); ?> DaisyRisk - Global Supply Chain Risk Intelligence. Semua hak dilindungi.</p>
                </div>
            </div>
        </footer>
    </div>
    <!-- /landing -->
    
    <!-- ======================== LOGIN/REGISTER OFFCANVAS ======================== -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="loginOffcanvas" style="width:420px">
        <div class="offcanvas-header" style="border-bottom:1px solid var(--bd);padding:20px 24px">
            <div class="d-flex align-items-center gap-2">
                <div class="logo-i" style="width:32px;height:32px;font-size:1rem">🌼</div>
                <h5 class="offcanvas-title mb-0" style="font-weight:700">DaisyRisk</h5>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-4">
            <div class="tab-switch mb-4">
                <button class="tab-sw-btn active" id="tabLogin" onclick="switchTab('login')">Login</button>
                <button class="tab-sw-btn" id="tabRegister" onclick="switchTab('register')">Daftar</button>
            </div>
            
            <!-- Login Form -->
            <div id="fLogin">
                <form action="<?php echo e(route('login')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <label class="olbl"><i class="fa-regular fa-envelope me-1"></i>Email</label>
                    <input class="oinp" type="email" name="email" placeholder="nama@perusahaan.com" required>
                    
                    <label class="olbl mt-3"><i class="fa-solid fa-lock me-1"></i>Password</label>
                    <input class="oinp" type="password" name="password" placeholder="********" required>
                    
                    <div class="text-end mb-3 mt-2">
                        <a href="#" style="font-size:.8rem;color:#F8B84E;text-decoration:none">Lupa password?</a>
                    </div>
                    
                    <button type="submit" class="bgrd btn w-100 py-3 fw-semibold fs-6">
                        🌼 Masuk <i class="fa-solid fa-arrow-right ms-1 fa-sm"></i>
                    </button>
                </form>
                
                <div class="odiv">atau lanjutkan dengan</div>
                
                <button class="oauth" onclick="alert('Google OAuth belum dikonfigurasi')">
                    <i class="fa-brands fa-google me-2"></i>Lanjutkan dengan Google
                </button>
                
                <p class="text-center mt-4" style="font-size:.82rem;color:var(--tx3)">
                    Belum punya akun? <a href="#" style="color:#F8B84E;text-decoration:none" onclick="switchTab('register');return false">Daftar gratis</a>
                </p>
            </div>
            
            <!-- Register Form -->
            <div id="fRegister" style="display:none">
                <form action="<?php echo e(route('register')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <label class="olbl"><i class="fa-regular fa-user me-1"></i>Nama Lengkap</label>
                    <input class="oinp" type="text" name="name" placeholder="John Doe" required>
                    
                    <label class="olbl mt-3"><i class="fa-regular fa-envelope me-1"></i>Email Kerja</label>
                    <input class="oinp" type="email" name="email" placeholder="nama@perusahaan.com" required>
                    
                    <label class="olbl mt-3"><i class="fa-solid fa-lock me-1"></i>Password</label>
                    <input class="oinp" type="password" name="password" placeholder="Min. 8 karakter" required>
                    
                    <label class="olbl mt-3"><i class="fa-solid fa-lock me-1"></i>Konfirmasi Password</label>
                    <input class="oinp" type="password" name="password_confirmation" placeholder="Ulangi password" required>
                    
                    <button type="submit" class="bgrd btn w-100 py-3 fw-semibold fs-6 mt-4">
                        🚀 Buat Akun Gratis <i class="fa-solid fa-arrow-right ms-1 fa-sm"></i>
                    </button>
                </form>
                
                <div class="odiv">atau daftar dengan</div>
                
                <button class="oauth" onclick="alert('Google OAuth belum dikonfigurasi')">
                    <i class="fa-brands fa-google me-2"></i>Lanjutkan dengan Google
                </button>
                
                <p class="text-center mt-3" style="font-size:.76rem;color:var(--tx3)">
                    Dengan mendaftar, Anda menyetujui <a href="#" style="color:#F8B84E;text-decoration:none">Syarat & Ketentuan</a> kami
                </p>
            </div>
        </div>
    </div>
    
    <!-- ======================== SCRIPTS ======================== -->
    <!-- jQuery -->
    <script src="<?php echo e(asset('landing-page/js/jquery-3.7.1.min.js')); ?>"></script>
    <!-- Bootstrap 5 -->
    <script src="<?php echo e(asset('landing-page/js/bootstrap.bundle.min.js')); ?>"></script>
    <!-- AOS -->
    <script src="<?php echo e(asset('landing-page/js/aos.js')); ?>"></script>
    <!-- Chart.js -->
    <script src="<?php echo e(asset('landing-page/js/chart.umd.min.js')); ?>"></script>
    <!-- Magnific Popup -->
    <script src="<?php echo e(asset('landing-page/js/jquery.magnific-popup.min.js')); ?>"></script>
    <!-- Main js -->
    <script src="<?php echo e(asset('landing-page/js/main.js')); ?>"></script>
    
    <script>
        // Navbar sticky & blur effect
        const navbar = document.getElementById('nbar');
        let lastScroll = 0;
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        });
        
        // Active menu on scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.nav-link-daisy');
        
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').includes(current)) {
                    link.classList.add('active');
                }
            });
        });
        
        // Tab switching
        function switchTab(tab) {
            const loginTab = document.getElementById('tabLogin');
            const registerTab = document.getElementById('tabRegister');
            const loginForm = document.getElementById('fLogin');
            const registerForm = document.getElementById('fRegister');
            
            if (tab === 'login') {
                loginTab.classList.add('active');
                registerTab.classList.remove('active');
                loginForm.style.display = 'block';
                registerForm.style.display = 'none';
            } else {
                registerTab.classList.add('active');
                loginTab.classList.remove('active');
                registerForm.style.display = 'block';
                loginForm.style.display = 'none';
            }
        }
        
        function switchToRegister() {
            switchTab('register');
        }

        // ---- Smooth Scroll to Contact Section ----
        function smoothScrollTo(id, event) {
            event.preventDefault();
            const target = document.getElementById(id);
            if (!target) return;
            const navbarHeight = document.getElementById('nbar').offsetHeight || 72;
            const top = target.getBoundingClientRect().top + window.pageYOffset - navbarHeight - 16;
            window.scrollTo({ top: top, behavior: 'smooth' });

            // Close mobile menu if open
            const mbMenu = document.getElementById('mbmenu');
            if (mbMenu && mbMenu.classList.contains('show')) {
                mbMenu.classList.remove('show');
                document.getElementById('barIcon') && (document.getElementById('barIcon').style.display = '');
                document.getElementById('xIcon') && (document.getElementById('xIcon').style.display = 'none');
            }
        }

        // ---- Button Ripple Effect ----
        const submitBtn = document.getElementById('contactSubmitBtn');
        if (submitBtn) {
            submitBtn.addEventListener('click', function (e) {
                const ripple = document.createElement('span');
                ripple.classList.add('btn-ripple');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                ripple.style.top  = (e.clientY - rect.top  - size / 2) + 'px';
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 700);
            });
        }

        // ---- Auto scroll to contact section if validation errors exist ----
        <?php if($errors->any()): ?>
            document.addEventListener('DOMContentLoaded', function () {
                const contactSection = document.getElementById('contact');
                if (contactSection) {
                    setTimeout(function () {
                        const navH = document.getElementById('nbar').offsetHeight || 72;
                        const top = contactSection.getBoundingClientRect().top + window.pageYOffset - navH - 16;
                        window.scrollTo({ top: top, behavior: 'smooth' });
                    }, 200);
                }
            });
        <?php endif; ?>

        // ---- Auto scroll to contact section if success flash exists ----
        <?php if(session('success')): ?>
            document.addEventListener('DOMContentLoaded', function () {
                const contactSection = document.getElementById('contact');
                if (contactSection) {
                    setTimeout(function () {
                        const navH = document.getElementById('nbar').offsetHeight || 72;
                        const top = contactSection.getBoundingClientRect().top + window.pageYOffset - navH - 16;
                        window.scrollTo({ top: top, behavior: 'smooth' });
                    }, 200);
                }
            });
        <?php endif; ?>
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\global-supply-chain\resources\views/welcome.blade.php ENDPATH**/ ?>