<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Global Supply Chain Risk Intelligence')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/daisy-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">
    @stack('styles')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="user-dashboard h-full font-sans antialiased flex flex-col">

@php
    // Force-fetch the freshest user data from DB on every page render.
    // This guarantees avatar & name in the navbar are always up-to-date
    // even right after a profile update (Auth::user() can be cached).
    $authUser = auth()->user()->fresh();
@endphp

    {{-- Top Navbar User --}}
    <nav class="user-header sticky top-0 z-50 border-b backdrop-blur-sm bg-white/95">
        <div class="mx-auto max-w-[1600px] px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">

                {{-- Brand --}}
                <a href="{{ route('user.dashboard') }}"
                   class="flex items-center gap-2 shrink-0">
                    <span class="text-lg">🌼</span>
                    <span class="text-sm font-bold text-amber-600 leading-tight">
                        DaisyRisk<br>
                        <span class="text-xs font-normal text-slate-600">Supply Chain Intel</span>
                    </span>
                </a>

                {{-- Navigation Menu --}}
                <div class="hidden md:flex md:items-center md:gap-1">
                    @php
                        $navLink = function (string $label, string $route, string $match = '') {
                            $active = request()->routeIs($match ?: $route);
                            $base   = 'px-3 py-2 rounded-md text-sm font-medium transition-colors';
                            $cls    = $active
                                ? "{$base} bg-amber-100 text-amber-800"
                                : "{$base} text-slate-600 hover:bg-amber-50 hover:text-amber-700";
                            return '<a href="' . route($route) . '" class="' . $cls . '">' . e($label) . '</a>';
                        };
                    @endphp

                    {!! $navLink('Dashboard',    'user.dashboard') !!}
                    {!! $navLink('Countries',    'user.countries.index', 'user.countries.*') !!}
                    {!! $navLink('Ports',        'user.ports.index') !!}
                    {!! $navLink('Weather',      'user.weather.index') !!}
                    {!! $navLink('Currency',     'user.currency.index') !!}
                    {!! $navLink('News',         'user.news.index') !!}
                    {!! $navLink('Compare',      'user.compare.index') !!}
                    {!! $navLink('Visualize',    'user.visualize.index') !!}
                    {!! $navLink('Watchlist',    'user.watchlist.index') !!}
                </div>

                {{-- Right side - User Info & Dropdown --}}
                <div class="flex items-center gap-2" x-data="{ open: false }" @click.away="open = false">

                    {{-- Avatar + Name (dropdown trigger) --}}
                    <button @click="open = !open"
                            class="flex items-center gap-2 rounded-xl px-2 py-1 text-sm text-slate-700 hover:bg-amber-50 transition-colors focus:outline-none">
                        {{-- Avatar circle --}}
                        <span class="user-nav-avatar inline-flex items-center justify-center w-8 h-8 rounded-full overflow-hidden text-white text-xs font-bold shadow-sm flex-shrink-0"
                              style="background: linear-gradient(135deg, #F59E0B, #D97706);">
                            @if($authUser->profile_photo)
                                @php
                                    $navAvatarUrl = str_starts_with($authUser->profile_photo, 'http')
                                        ? $authUser->profile_photo
                                        : asset('storage/' . $authUser->profile_photo);
                                @endphp
                                <img src="{{ $navAvatarUrl }}" alt="Avatar"
                                     class="w-full h-full object-cover"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <span style="display:none;width:100%;height:100%;align-items:center;justify-content:center;">
                                    {{ strtoupper(substr($authUser->name, 0, 1)) }}
                                </span>
                            @else
                                {{ strtoupper(substr($authUser->name, 0, 1)) }}
                            @endif
                        </span>
                        <span class="user-nav-name hidden sm:inline font-medium">{{ $authUser->name }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Dropdown --}}
                    <div x-show="open" x-transition
                         class="absolute right-4 top-14 w-52 bg-white rounded-xl shadow-xl border border-amber-100 overflow-hidden z-[999]"
                         style="display:none;">
                        <div class="px-4 py-3 bg-gradient-to-br from-amber-50 to-white border-b border-amber-100">
                            <p class="text-sm font-bold text-slate-800 truncate">{{ $authUser->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $authUser->email }}</p>
                        </div>
                        <a href="{{ route('user.profile.show') }}"
                           class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:bg-amber-50 hover:text-amber-700 transition-colors">
                            👤 My Profile
                        </a>
                        <div class="border-t border-slate-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    🚪 Logout
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Mobile hamburger --}}
                    <button id="mobile-menu-btn" type="button"
                            class="md:hidden rounded-md p-2 text-slate-600 hover:bg-amber-50 hover:text-amber-700 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-amber-200 bg-white px-4 pb-3 pt-2 space-y-1">
            <a href="{{ route('user.dashboard') }}"      class="block rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-amber-50 hover:text-amber-700">Dashboard</a>
            <a href="{{ route('user.countries.index') }}" class="block rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-amber-50 hover:text-amber-700">Countries</a>
            <a href="{{ route('user.ports.index') }}"    class="block rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-amber-50 hover:text-amber-700">Ports</a>
            <a href="{{ route('user.weather.index') }}"  class="block rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-amber-50 hover:text-amber-700">Weather</a>
            <a href="{{ route('user.currency.index') }}" class="block rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-amber-50 hover:text-amber-700">Currency</a>
            <a href="{{ route('user.news.index') }}"     class="block rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-amber-50 hover:text-amber-700">News</a>
            <a href="{{ route('user.compare.index') }}"        class="block rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-amber-50 hover:text-amber-700">Compare</a>
            <a href="{{ route('user.visualize.index') }}"class="block rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-amber-50 hover:text-amber-700">Visualize</a>
            <a href="{{ route('user.watchlist.index') }}" class="block rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-amber-50 hover:text-amber-700">Watchlist</a>
            <div class="border-t border-amber-200 my-2"></div>
            <div class="px-3 py-2 text-xs text-slate-500">{{ Auth::user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left rounded-md px-3 py-2 text-sm text-slate-600 hover:bg-red-50 hover:text-red-600">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    {{-- Page content with flower decorations --}}
    <main class="flex-1 overflow-y-auto relative" style="background-color: var(--dr-bg, #FFF9EC);">
        
        {{-- Flower Decorations --}}
        <div class="flower-decorations">
            <div class="flower-left">
                <img src="{{ asset('assets/bunga1.png') }}" alt="Daisy Flower" onerror="this.style.display='none'">
            </div>
            <div class="flower-right">
                <img src="{{ asset('assets/bunga2.png') }}" alt="Daisy Flower" onerror="this.style.display='none'">
            </div>
        </div>

        <div class="mx-auto max-w-none px-3 py-6 sm:px-4 lg:px-6 xl:px-8 relative z-10">
            {{-- Flash messages --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-emerald-500/10 border border-emerald-500/30 px-4 py-3 text-emerald-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-500/10 border border-red-500/30 px-4 py-3 text-red-700 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
