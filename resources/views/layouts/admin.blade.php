<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard — DaisyRisk')</title>
    
    {{-- Inter Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Heroicons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/heroicons@2.0.18/24/outline/style.css">
    
    {{-- Custom Admin Styles --}}
    <style>
        /* ══════════════════════════════════════════════════════════════
           DAISYRISK ADMIN DASHBOARD - MODERN LAYOUT
           Based on reference design with Inter font & modern UI
           ══════════════════════════════════════════════════════════════ */
           
        :root {
            --primary-color: #3B82F6;
            --primary-light: #DBEAFE;
            --secondary-color: #F59E0B;
            --success-color: #10B981;
            --danger-color: #EF4444;
            --warning-color: #F59E0B;
            --info-color: #06B6D4;
            --dark-color: #1F2937;
            --light-color: #F8FAFC;
            --border-color: #E5E7EB;
            --sidebar-width: 280px;
            --navbar-height: 72px;
        }
        
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--light-color);
            margin: 0;
            padding: 0;
            font-size: 14px;
            line-height: 1.5;
            color: #374151;
            overflow-x: hidden;
        }
        
        /* ── MAIN LAYOUT ──────────────────────────────────────────── */
        .admin-layout {
            display: flex;
            min-height: 100vh;
            background-color: var(--light-color);
        }
        
        /* ── SIDEBAR ──────────────────────────────────────────────── */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #FFFFFF 0%, #FEFEFE 100%);
            border-right: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header {
            padding: 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .sidebar-logo {
            font-size: 28px;
            line-height: 1;
        }
        
        .sidebar-brand {
            font-size: 20px;
            font-weight: 800;
            color: var(--dark-color);
            text-decoration: none;
        }
        
        .sidebar-nav {
            flex: 1;
            padding: 24px 0;
            overflow-y: auto;
        }
        
        .nav-section {
            margin-bottom: 8px;
        }
        
        .nav-section-title {
            font-size: 11px;
            font-weight: 600;
            color: #9CA3AF;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0 24px 12px;
            margin-bottom: 8px;
        }
        
        .nav-item {
            margin: 0;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: #6B7280;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            border-right: 3px solid transparent;
        }
        
        .nav-link:hover {
            background-color: #F3F4F6;
            color: var(--primary-color);
        }
        
        .nav-link.active {
            background-color: var(--primary-light);
            color: var(--primary-color);
            border-right-color: var(--primary-color);
            font-weight: 600;
        }
        
        .nav-icon {
            font-size: 20px;
            min-width: 20px;
        }
        
        /* ── MAIN CONTENT AREA ────────────────────────────────────── */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* ── TOP NAVBAR ───────────────────────────────────────────── */
        .admin-navbar {
            height: var(--navbar-height);
            background: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        .navbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        /* ── MOBILE HAMBURGER MENU ──────────────────────────────── */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--dark-color);
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }
        
        .mobile-menu-toggle:hover {
            background-color: #F3F4F6;
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }
        
        /* ══════════════════════════════════════════════════════════════
           RESPONSIVE DESIGN - ADMIN LAYOUT
           ══════════════════════════════════════════════════════════════ */
        
        /* Mobile Portrait (max-width: 767px) */
        @media (max-width: 767px) {
            :root {
                --sidebar-width: 280px;
                --navbar-height: 64px;
            }
            
            .mobile-menu-toggle {
                display: block;
            }
            
            .admin-sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                height: 100vh;
                z-index: 999;
                transition: left 0.3s ease;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            }
            
            .admin-sidebar.show {
                left: 0;
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .admin-navbar {
                padding: 0 20px;
            }
            
            .admin-content {
                padding: 20px 16px;
            }
            
            .page-header {
                margin-bottom: 20px;
            }
            
            .page-title {
                font-size: 24px;
            }
        }
        
        /* Mobile Landscape & Small Tablet (768px - 1023px) */
        @media (min-width: 768px) and (max-width: 1023px) {
            :root {
                --sidebar-width: 260px;
            }
            
            .admin-navbar {
                padding: 0 24px;
            }
            
            .admin-content {
                padding: 24px 20px;
            }
        }
        
        /* Large Tablet & Desktop (1024px+) */
        @media (min-width: 1024px) {
            :root {
                --sidebar-width: 280px;
            }
            
            .mobile-menu-toggle {
                display: none;
            }
            
            .admin-sidebar {
                position: fixed;
                left: 0;
            }
        }
        
        /* Large Desktop (1440px+) */
        @media (min-width: 1440px) {
            .admin-content {
                max-width: 1400px;
                margin: 0 auto;
                padding: 32px 40px;
            }
        }
        
        /* Touch Device Optimizations */
        @media (hover: none) {
            .nav-link {
                min-height: 48px;
                touch-action: manipulation;
            }
            
            .mobile-menu-toggle {
                min-height: 44px;
                min-width: 44px;
            }
        }
        
        .navbar-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark-color);
            margin: 0;
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .notification-icon {
            position: relative;
            padding: 8px;
            color: #6B7280;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .notification-icon:hover {
            background-color: #F3F4F6;
            color: var(--primary-color);
        }
        
        .notification-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            background-color: var(--danger-color);
            color: white;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 10px;
            min-width: 18px;
            text-align: center;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 12px;
            transition: all 0.2s ease;
        }
        
        .user-profile:hover {
            background-color: #F3F4F6;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
            font-size: 16px;
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--dark-color);
            margin: 0;
        }
        
        .user-role {
            font-size: 12px;
            color: #6B7280;
            margin: 0;
        }
        
        /* ── CONTENT AREA ─────────────────────────────────────────── */
        .admin-content {
            flex: 1;
            padding: 32px;
            background-color: var(--light-color);
        }
        
        /* ── CARDS ────────────────────────────────────────────────── */
        .card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid #F3F4F6;
            background: linear-gradient(135deg, #FAFAFA 0%, #FFFFFF 100%);
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-color);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .card-body {
            padding: 24px;
        }
        
        /* ── STATISTICS CARDS ─────────────────────────────────────── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }
        
        .stat-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }
        
        .stat-content {
            flex: 1;
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark-color);
            line-height: 1;
            margin-bottom: 4px;
        }
        
        .stat-label {
            font-size: 14px;
            font-weight: 600;
            color: #6B7280;
            margin-bottom: 8px;
        }
        
        .stat-trend {
            font-size: 12px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        /* ── RESPONSIVE DESIGN ────────────────────────────────────── */
        @media (max-width: 1024px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .admin-sidebar.show {
                transform: translateX(0);
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .admin-content {
                padding: 20px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 16px;
            }
        }
        
        @media (max-width: 768px) {
            .admin-navbar {
                padding: 0 16px;
            }
            
            .navbar-title {
                font-size: 20px;
            }
            
            .user-info {
                display: none;
            }
            
            .admin-content {
                padding: 16px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* ── UTILITY CLASSES ──────────────────────────────────────── */
        .text-primary { color: var(--primary-color) !important; }
        .text-secondary { color: var(--secondary-color) !important; }
        .text-success { color: var(--success-color) !important; }
        .text-danger { color: var(--danger-color) !important; }
        .text-warning { color: var(--warning-color) !important; }
        .text-info { color: var(--info-color) !important; }
        
        .bg-primary-light { background-color: var(--primary-light) !important; }
        .bg-success-light { background-color: #D1FAE5 !important; }
        .bg-warning-light { background-color: #FEF3C7 !important; }
        .bg-danger-light { background-color: #FEE2E2 !important; }
        .bg-info-light { background-color: #CFFAFE !important; }
        
        /* ── ALERTS ───────────────────────────────────────────────── */
        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: #D1FAE5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }
        
        .alert-error {
            background-color: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }
        
        .alert-warning {
            background-color: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
        }
    </style>
    
    @stack('styles')
</head>

<body>
    <div class="admin-layout">
        
        {{-- ══════════════════════════════════════════════════════════════
             SIDEBAR NAVIGATION
             ══════════════════════════════════════════════════════════════ --}}
        <aside class="admin-sidebar" id="adminSidebar">
            {{-- Sidebar Header --}}
            <div class="sidebar-header">
                <div class="sidebar-logo">🌼</div>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                    Daisy<span class="text-warning">Risk</span>
                </a>
            </div>
            
            {{-- Sidebar Navigation --}}
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main</div>
                    <div class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <span class="nav-icon">📊</span>
                            Dashboard
                        </a>
                    </div>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Management</div>
                    <div class="nav-item">
                        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <span class="nav-icon">👥</span>
                            User Management
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('admin.ports.index') }}" class="nav-link {{ request()->routeIs('admin.ports.*') ? 'active' : '' }}">
                            <span class="nav-icon">⚓</span>
                            Port Dataset
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('admin.articles.index') }}" class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                            <span class="nav-icon">📰</span>
                            Article Analysis
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('admin.contact-messages.index') }}" class="nav-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                            <span class="nav-icon">💬</span>
                            Contact Messages
                        </a>
                    </div>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">Monitoring</div>
                    <div class="nav-item">
                        <a href="{{ route('admin.api-logs.index') }}" class="nav-link {{ request()->routeIs('admin.api-logs.*') ? 'active' : '' }}">
                            <span class="nav-icon">📡</span>
                            API Logs
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('admin.activity-logs.index') }}" class="nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                            <span class="nav-icon">📋</span>
                            Activity Logs
                        </a>
                    </div>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    <div class="nav-item">
                        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <span class="nav-icon">⚙️</span>
                            Settings
                        </a>
                    </div>
                    <div class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <span class="nav-icon">🚪</span>
                            Logout
                        </a>
                    </div>
                </div>
            </nav>
        </aside>
        
        {{-- ══════════════════════════════════════════════════════════════
             MAIN CONTENT AREA
             ══════════════════════════════════════════════════════════════ --}}
        <main class="admin-main">
            
            {{-- Top Navbar --}}
            <header class="admin-navbar">
                <div class="navbar-left">
                    <button class="mobile-menu-toggle" id="mobileMenuToggle">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="navbar-title">@yield('page-title', 'Dashboard')</h1>
                </div>
                
                <div class="navbar-right">
                    {{-- Notification Icon --}}
                    <div class="notification-icon">
                        <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 19V20H3V19L5 17V11C5 7.9 7 5.2 10 4.3V4C10 2.9 10.9 2 12 2S14 2.9 14 4V4.3C17 5.2 19 7.9 19 11V17L21 19ZM17 11C17 8.2 15.3 5.9 12.5 5.1C12.3 5 12.2 5 12 5S11.7 5 11.5 5.1C8.7 5.9 7 8.2 7 11V18H17V11Z"/>
                        </svg>
                        @php
                            $unreadNotifications = 3; // This would come from a real count
                        @endphp
                        @if($unreadNotifications > 0)
                            <span class="notification-badge">{{ $unreadNotifications }}</span>
                        @endif
                    </div>
                    
                    {{-- User Profile --}}
                    <div class="user-profile">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <div class="user-name">{{ Auth::user()->name }}</div>
                            <div class="user-role">Administrator</div>
                        </div>
                    </div>
                </div>
            </header>
            
            {{-- Page Content --}}
            <div class="admin-content">
                
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        <span>✅</span>
                        {{ session('success') }}
                    </div>
                @endif
                
                @if (session('error'))
                    <div class="alert alert-error">
                        <span>❌</span>
                        {{ session('error') }}
                    </div>
                @endif
                
                @if (session('warning'))
                    <div class="alert alert-warning">
                        <span>⚠️</span>
                        {{ session('warning') }}
                    </div>
                @endif
                
                {{-- Main Content --}}
                @yield('content')
                
            </div>
            
        </main>
        
        {{-- Mobile Sidebar Overlay --}}
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
    </div>
    
    {{-- Logout Form --}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    
    {{-- Bootstrap 5 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    {{-- Modern Mobile Sidebar Toggle Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('adminSidebar');
            const toggleBtn = document.getElementById('mobileMenuToggle');
            const overlay = document.getElementById('sidebarOverlay');
            
            // Toggle sidebar
            function toggleSidebar() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
            }
            
            // Close sidebar
            function closeSidebar() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            }
            
            // Event listeners
            if (toggleBtn) {
                toggleBtn.addEventListener('click', toggleSidebar);
            }
            
            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }
            
            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                    closeSidebar();
                }
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) {
                    closeSidebar();
                }
            });
            
            // Close sidebar when navigation link is clicked on mobile
            const navLinks = sidebar.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 1024) {
                        setTimeout(closeSidebar, 100);
                    }
                });
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
