<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Global Supply Chain Risk Intelligence')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/daisy-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/landing-styles.css') }}">
    @stack('styles')
</head>

<body class="public-dashboard h-full font-sans antialiased flex flex-col">

    {{-- Top Navbar Public --}}
    <nav class="dr-public-header sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">

                {{-- Brand --}}
                <a href="{{ route('public.landing') }}"
                   class="flex items-center gap-2 shrink-0">
                    <span class="text-2xl leading-none">🌼</span>
                    <div>
                        <span class="block text-sm font-extrabold text-amber-600 leading-tight">DaisyRisk</span>
                        <span class="block text-xs font-normal text-slate-500">Global Supply Chain</span>
                    </div>
                </a>

                {{-- Navigation Menu --}}
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('welcome') }}" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        Home
                    </a>
                    <a href="{{ route('landing.about') }}" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        About
                    </a>
                    <a href="{{ route('landing.countries') }}" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        Countries
                    </a>
                    <a href="{{ route('landing.ports') }}" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        Ports
                    </a>
                    <a href="{{ route('landing.contact') }}" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        Contact
                    </a>
                    <a href="{{ route('info.data-sources') }}" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        Data Sources
                    </a>
                    <a href="{{ route('info.api-docs') }}" 
                       class="text-slate-600 hover:text-amber-600 font-medium text-sm transition-colors">
                        API Docs
                    </a>
                </div>

                {{-- Right side --}}
                <div class="flex items-center gap-3">
                    @guest
                        <a href="{{ route('register') }}"
                           class="dr-btn dr-btn-secondary dr-btn-sm hidden sm:inline-flex">
                            Daftar
                        </a>
                        <a href="{{ route('login') }}"
                           class="dr-btn dr-btn-primary dr-btn-sm">
                            Masuk
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}"
                           class="dr-btn dr-btn-primary dr-btn-sm">
                            Dashboard
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    {{-- Page content --}}
    <main class="flex-1 overflow-y-auto" style="background-color: var(--dr-bg);">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 dr-content">

            {{-- Flash messages --}}
            @if (session('success'))
                <div class="dr-alert dr-alert-success">✅ {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="dr-alert dr-alert-danger">❌ {{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    {{-- Footer Section --}}
    @hasSection('footer')
        @yield('footer')
    @else
       
    @endif

    @stack('scripts')
</body>
</html>
