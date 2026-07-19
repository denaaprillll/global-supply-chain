<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DaisyRisk - Global Supply Chain Risk Intelligence</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FDB022;
            --primary-hover: #F59E0B;
            --primary-light: #FFF8EB;
            --text-dark: #111827;
            --text-gray: #4B5563;
            --text-light: #9CA3AF;
            --bg-main: #FFFDF2;
            --bg-white: #FFFFFF;
            --border-color: #F3F4F6;
            
            --success: #10B981;
            --success-bg: #D1FAE5;
            --danger: #EF4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(180deg, var(--bg-main) 0%, var(--bg-white) 100%);
            color: var(--text-dark);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 20px;
            font-weight: 700;
            text-decoration: none;
            color: var(--text-dark);
        }

        .logo span {
            color: var(--primary);
        }

        .logo svg {
            width: 32px;
            height: 32px;
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            gap: 32px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-gray);
            font-weight: 500;
            font-size: 14px;
            transition: color 0.2s;
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--text-dark);
        }

        .nav-links a.active {
            border-bottom: 2px solid var(--primary);
            padding-bottom: 4px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 9999px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .btn svg {
            width: 16px;
            height: 16px;
        }

        .btn-outline {
            background: var(--bg-white);
            color: var(--text-gray);
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .btn-outline:hover {
            background: #F9FAFB;
            color: var(--text-dark);
        }

        .btn-primary {
            background: var(--primary);
            color: var(--text-dark);
            box-shadow: 0 4px 6px -1px rgba(253, 176, 34, 0.2);
            padding: 10px 24px;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 8px -1px rgba(253, 176, 34, 0.3);
        }

        /* Hero Section */
        .hero {
            display: flex;
            align-items: center;
            gap: 48px;
            padding: 64px 0 96px;
            flex-grow: 1;
        }

        .hero-content {
            flex: 5;
            position: relative;
            z-index: 10;
        }

        .tagline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            background: var(--primary-light);
            border: 1px solid rgba(253, 176, 34, 0.2);
            border-radius: 9999px;
            color: #B45309;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 32px;
        }

        .dot {
            width: 8px;
            height: 8px;
            background: var(--primary);
            border-radius: 50%;
        }

        .hero-title {
            font-size: 56px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
            letter-spacing: -0.02em;
        }

        .hero-title .highlight {
            color: var(--primary);
        }

        .hero-desc {
            font-size: 18px;
            color: var(--text-gray);
            margin-bottom: 40px;
            max-width: 480px;
        }

        .hero-actions {
            display: flex;
            gap: 16px;
        }

        .hero-actions .btn {
            padding: 14px 28px;
            font-size: 15px;
        }

        .hero-actions .btn svg {
            width: 20px;
            height: 20px;
        }

        /* Mockup */
        .hero-mockup {
            flex: 7;
            position: relative;
        }

        .decor-blob {
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: var(--primary);
            opacity: 0.15;
            filter: blur(50px);
            z-index: 0;
        }
        .decor-1 { top: -40px; right: -20px; }
        .decor-2 { bottom: -40px; left: 40px; background: #FEF08A; opacity: 0.3;}

        .mockup-window {
            background: var(--bg-white);
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1);
            border: 1px solid var(--border-color);
            position: relative;
            z-index: 1;
            transform: rotate(1deg);
            transition: transform 0.5s ease;
            overflow: hidden;
        }

        .mockup-window:hover {
            transform: rotate(0deg);
        }

        .mockup-header {
            background: #F9FAFB;
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
        }

        .mockup-dots {
            display: flex;
            gap: 6px;
        }

        .mockup-dots span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }
        .dot-r { background: #F87171; }
        .dot-y { background: #FBBF24; }
        .dot-g { background: #34D399; }

        .mockup-url {
            margin: 0 auto;
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 10px;
            color: var(--text-light);
            padding: 4px 64px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .mockup-url svg { width: 12px; height: 12px; }

        .mockup-body {
            padding: 24px;
            display: flex;
            gap: 24px;
        }

        /* Mockup inner elements */
        .sidebar { width: 180px; flex-shrink: 0; }
        .sidebar-logo {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .sidebar-logo span { color: var(--primary); }
        .sidebar-logo svg { width: 18px; height: 18px; color: var(--primary); }

        .menu-item {
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-gray);
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }
        .menu-item svg { width: 16px; height: 16px; }
        .menu-item.active { background: var(--primary-light); color: #B45309; }

        .risk-score-widget {
            margin-top: 32px;
            background: #F9FAFB;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px;
        }
        .widget-title { font-size: 10px; color: var(--text-light); text-transform: uppercase; font-weight: 600; margin-bottom: 4px; }
        .widget-value { font-size: 24px; font-weight: 700; display: flex; align-items: flex-end; gap: 4px;}
        .widget-value span { font-size: 12px; color: var(--text-light); font-weight: 400; padding-bottom: 4px;}
        .badge-success { background: var(--success-bg); color: var(--success); font-size: 10px; padding: 2px 6px; border-radius: 4px; font-weight: 600; display: inline-block; margin-top: 4px;}
        .chart-mock { width: 100%; height: 32px; margin-top: 8px; color: var(--success); }

        .dashboard-main { flex-grow: 1; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }
        .stat-card {
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 12px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }
        .stat-title { font-size: 10px; color: var(--text-light); margin-bottom: 4px; }
        .stat-val { font-size: 14px; font-weight: 700; display: flex; align-items: center; gap: 6px;}

        .main-panels { display: flex; gap: 16px; }
        .map-panel {
            flex-grow: 1;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }
        .panel-title { font-size: 12px; font-weight: 600; margin-bottom: 8px; }
        .map-placeholder {
            height: 140px;
            background: #EFF6FF;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }
        .map-placeholder::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0.3;
            background-image: radial-gradient(#94a3b8 1px, transparent 1px);
            background-size: 10px 10px;
        }
        .pulse-dot {
            position: absolute;
            width: 8px;
            height: 8px;
            background: var(--danger);
            border-radius: 50%;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2);
            animation: pulse 2s infinite;
        }
        .dot-amber {
            position: absolute;
            width: 6px;
            height: 6px;
            background: var(--primary);
            border-radius: 50%;
            top: 30%; left: 25%;
            box-shadow: 0 0 0 3px rgba(253, 176, 34, 0.2);
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .news-panel {
            width: 180px;
            flex-shrink: 0;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 12px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }
        .news-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .news-link { font-size: 8px; color: var(--primary); font-weight: 500; }
        .news-item { display: flex; gap: 8px; margin-bottom: 12px; }
        .news-img { width: 32px; height: 32px; border-radius: 4px; background: #E5E7EB; flex-shrink: 0; overflow: hidden; }
        .news-img img { width: 100%; height: 100%; object-fit: cover; }
        .news-tag { font-size: 7px; padding: 2px 4px; border-radius: 2px; font-weight: 700; margin-bottom: 2px; display: inline-block;}
        .tag-eco { background: #EFF6FF; color: #2563EB; }
        .tag-ship { background: #EEF2FF; color: #4F46E5; }
        .news-time { font-size: 7px; color: var(--text-light); margin-left: 4px; }
        .news-title { font-size: 9px; font-weight: 500; line-height: 1.2; }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            text-align: center;
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 40px;
        }

        .section-icon {
            color: var(--primary);
            margin-bottom: 32px;
            display: flex;
            justify-content: center;
        }
        .section-icon svg { width: 24px; height: 24px; }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 48px;
            text-align: left;
        }

        .feature-card {
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--primary-light);
            border: 1px solid rgba(253, 176, 34, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            flex-shrink: 0;
        }
        .feature-icon svg { width: 24px; height: 24px; }

        .feature-content h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .feature-content p {
            font-size: 14px;
            color: var(--text-gray);
            line-height: 1.6;
        }

        /* Stats Section */
        .stats-bar {
            margin-top: 80px;
            background: #FFFDF2;
            border: 1px solid rgba(253, 176, 34, 0.2);
            border-radius: 24px;
            padding: 40px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        }

        .stats-bg-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.3;
            background-image: linear-gradient(to right, var(--primary) 1px, transparent 1px), linear-gradient(to bottom, var(--primary) 1px, transparent 1px);
            background-size: 24px 24px;
            z-index: 0;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 1;
        }

        .stat-icon {
            color: var(--primary);
        }
        .stat-icon svg { width: 48px; height: 48px; }

        .stat-info .val {
            font-size: 32px;
            font-weight: 800;
            color: var(--text-dark);
        }
        .stat-info .label {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-gray);
        }

        .stat-divider {
            width: 1px;
            height: 64px;
            background: rgba(253, 176, 34, 0.3);
            position: relative;
            z-index: 1;
        }

        @media (max-width: 992px) {
            .hero { flex-direction: column; text-align: center; }
            .hero-desc { margin: 0 auto 40px; }
            .hero-actions { justify-content: center; }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
            .stats-bar { flex-direction: column; gap: 32px; align-items: flex-start; }
            .stat-divider { width: 100%; height: 1px; }
        }

        @media (max-width: 768px) {
            .features-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .hero-title { font-size: 40px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Navbar -->
        <nav class="navbar">
            <a href="/" class="logo">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C10.8954 2 10 2.89543 10 4C10 5.10457 10.8954 6 12 6C13.1046 6 14 5.10457 14 4C14 2.89543 13.1046 2 12 2Z"/>
                    <circle cx="12" cy="12" r="3" fill="#FDB022" stroke="white" stroke-width="1"/>
                    <path d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.071-7.071l-1.414 1.414M6.343 17.657l-1.414 1.414M17.657 17.657l1.414 1.414M6.343 6.343L4.929 4.929" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                Daisy<span>Risk</span>
            </a>
            <div class="nav-links">
                <a href="#" class="active">Beranda</a>
                <a href="#fitur">Fitur</a>
                <a href="#tentang">Tentang Platform</a>
                <a href="#sumber-data">Sumber Data</a>
                <a href="#dokumentasi">Dokumentasi API</a>
                <a href="#kontak">Kontak</a>
            </div>
            <div class="nav-actions">
                <a href="/public/dashboard" class="btn btn-outline">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Masuk
                </a>
                <a href="/public/dashboard" class="btn btn-primary">
                    Mulai Sekarang
                </a>
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="hero">
            <div class="hero-content">
                <div class="tagline">
                    <span class="dot"></span>
                    Global Supply Chain Risk Intelligence Platform
                </div>
                
                <h1 class="hero-title">
                    Pantau Risiko.<br/>
                    Ambil Keputusan.<br/>
                    <span class="highlight">Amankan Rantai Pasok Global.</span>
                </h1>
                
                <p class="hero-desc">
                    DaisyRisk membantu perusahaan memantau kondisi global secara real-time, menganalisis risiko, dan mengambil keputusan yang lebih cerdas untuk rantai pasok yang lebih aman dan efisien.
                </p>
                
                <div class="hero-actions">
                    <a href="/public/dashboard" class="btn btn-primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        Jelajahi Dashboard
                    </a>
                    <a href="#fitur" class="btn btn-outline">
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
                        Lihat Cara Kerja
                    </a>
                </div>
            </div>
            
            <div class="hero-mockup">
                <div class="decor-blob decor-1"></div>
                <div class="decor-blob decor-2"></div>
                
                <div class="mockup-window">
                    <div class="mockup-header">
                        <div class="mockup-dots">
                            <span class="dot-r"></span>
                            <span class="dot-y"></span>
                            <span class="dot-g"></span>
                        </div>
                        <div class="mockup-url">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
                            daisyrisk.app
                        </div>
                    </div>
                    <div class="mockup-body">
                        <div class="sidebar">
                            <div class="sidebar-logo">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C10.8954 2 10 2.89543 10 4C10 5.10457 10.8954 6 12 6C13.1046 6 14 5.10457 14 4C14 2.89543 13.1046 2 12 2Z"/>
                                    <circle cx="12" cy="12" r="3" fill="#FDB022"/>
                                </svg>
                                Daisy<span>Risk</span>
                            </div>
                            
                            <div class="menu-item active">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                Dashboard
                            </div>
                            <div class="menu-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Country Overview
                            </div>
                            <div class="menu-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                Risk Monitoring
                            </div>
                            <div class="menu-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                                Weather Monitoring
                            </div>
                            
                            <div class="risk-score-widget">
                                <div class="widget-title">Risk Score Global</div>
                                <div class="widget-value">28 <span>/100</span></div>
                                <div class="badge-success">LOW RISK</div>
                                <svg class="chart-mock" fill="none" stroke="currentColor" viewBox="0 0 100 30" preserveAspectRatio="none">
                                    <path d="M0 25 L10 20 L20 22 L30 15 L40 18 L50 10 L60 12 L70 5 L80 8 L90 2 L100 5" stroke-width="2" vector-effect="non-scaling-stroke"></path>
                                    <path d="M0 30 L0 25 L10 20 L20 22 L30 15 L40 18 L50 10 L60 12 L70 5 L80 8 L90 2 L100 5 L100 30 Z" fill="currentColor" fill-opacity="0.1" stroke="none"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="dashboard-main">
                            <div class="stats-grid">
                                <div class="stat-card">
                                    <div class="stat-title">Pilih Negara</div>
                                    <div class="stat-val">🇩🇪 Germany</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-title">GDP (Nominal)</div>
                                    <div class="stat-val">$4.45 Trillion</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-title">Inflasi</div>
                                    <div class="stat-val">2.4%</div>
                                </div>
                                <div class="stat-card">
                                    <div class="stat-title">Risk Score</div>
                                    <div class="stat-val">22 <span class="badge-success">LOW RISK</span></div>
                                </div>
                            </div>
                            
                            <div class="main-panels">
                                <div class="map-panel">
                                    <div class="panel-title">Global Weather Monitoring</div>
                                    <div class="map-placeholder">
                                        <div class="pulse-dot"></div>
                                        <div class="dot-amber"></div>
                                    </div>
                                </div>
                                
                                <div class="news-panel">
                                    <div class="news-header">
                                        <div class="panel-title" style="margin:0;">News Intelligence</div>
                                        <a href="#" class="news-link">Lihat semua</a>
                                    </div>
                                    
                                    <div class="news-item">
                                        <div class="news-img">
                                            <img src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?w=100&h=100&fit=crop" alt="News">
                                        </div>
                                        <div>
                                            <div>
                                                <span class="news-tag tag-eco">ECONOMY</span>
                                                <span class="news-time">2 jam lalu</span>
                                            </div>
                                            <div class="news-title">Germany economic growth remains stable in Q1 2024</div>
                                        </div>
                                    </div>
                                    
                                    <div class="news-item">
                                        <div class="news-img">
                                            <img src="https://images.unsplash.com/photo-1493934558415-9d19f0b2b4d2?w=100&h=100&fit=crop" alt="News">
                                        </div>
                                        <div>
                                            <div>
                                                <span class="news-tag tag-ship">SHIPPING</span>
                                                <span class="news-time">5 jam lalu</span>
                                            </div>
                                            <div class="news-title">Shipping rates drop slightly in major trade lanes</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        
        <!-- Features Section -->
        <section class="features-section" id="fitur">
            <h2 class="section-title">Semua yang Anda Butuhkan dalam Satu Platform</h2>
            <div class="section-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                     <path d="M12 2C10.8954 2 10 2.89543 10 4C10 5.10457 10.8954 6 12 6C13.1046 6 14 5.10457 14 4C14 2.89543 13.1046 2 12 2Z"/>
                     <circle cx="12" cy="12" r="3" fill="#FDB022"/>
                </svg>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="feature-content">
                        <h3>Pemantauan Global</h3>
                        <p>Pantau kondisi ekonomi, cuaca, kurs, berita, dan risiko dari seluruh dunia secara real-time.</p>
                    </div>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div class="feature-content">
                        <h3>Risk Scoring Cerdas</h3>
                        <p>Algoritma cerdas menghitung risiko otomatis untuk membantu pengambilan keputusan.</p>
                    </div>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div class="feature-content">
                        <h3>Peta Interaktif</h3>
                        <p>Visualisasi peta cuaca dan lokasi pelabuhan global yang mudah dipahami.</p>
                    </div>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                    </div>
                    <div class="feature-content">
                        <h3>Analitik & Visualisasi</h3>
                        <p>Grafik interaktif untuk memahami tren dan dampak terhadap bisnis Anda.</p>
                    </div>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div class="feature-content">
                        <h3>Intelligence Berita</h3>
                        <p>Dapatkan berita ekonomi, logistik, dan geopolitik yang relevan dan terupdate.</p>
                    </div>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <div class="feature-content">
                        <h3>Watchlist</h3>
                        <p>Simpan negara favorit dan pantau perubahannya dengan mudah.</p>
                    </div>
                </div>
            </div>
            
            <div class="stats-bar">
                <div class="stats-bg-pattern"></div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                    </div>
                    <div class="stat-info">
                        <div class="val">195+</div>
                        <div class="label">Negara Dipantau</div>
                    </div>
                </div>
                
                <div class="stat-divider"></div>
                
                <div class="stat-item">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="5" r="3"></circle>
                            <line x1="12" y1="22" x2="12" y2="8"></line>
                            <path d="M5 12H2a10 10 0 0 0 20 0h-3"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <div class="val">1,200+</div>
                        <div class="label">Pelabuhan Global</div>
                    </div>
                </div>
                
                <div class="stat-divider"></div>
                
                <div class="stat-item">
                    <div class="stat-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                    </div>
                    <div class="stat-info">
                        <div class="val">7+</div>
                        <div class="label">Sumber Data Terintegrasi</div>
                    </div>
                </div>
                
                <div class="stat-divider"></div>
                
                <div class="stat-item">
                    <div class="stat-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                    </div>
                    <div class="stat-info">
                        <div class="val">Real-time</div>
                        <div class="label">Pemantauan 24/7</div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
