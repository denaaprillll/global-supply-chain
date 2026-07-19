<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Global Supply Chain Risk Intelligence')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="h-full font-sans antialiased text-slate-100 bg-slate-900 flex flex-col">

    {{-- ── Top Navbar ──────────────────────────────────────────── --}}
    <nav class="sticky top-0 z-50 border-b border-slate-800 bg-slate-950/95 backdrop-blur">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">

                {{-- Brand --}}
                <a href="{{ route('public.dashboard') }}"
                   class="flex items-center gap-2 shrink-0">
                    <span class="text-lg">🌍</span>
                    <span class="text-sm font-bold text-emerald-400 leading-tight">
                        Global Supply Chain<br>
                        <span class="text-xs font-normal text-slate-400">Risk Intelligence</span>
                    </span>
                </a>

                {{-- Nav links --}}
                <div class="hidden md:flex md:items-center md:gap-1">
                    @php
                        $navLink = function (string $label, string $route, string $match = '') {
                            $active = request()->routeIs($match ?: $route);
                            $base   = 'px-3 py-2 rounded-md text-sm font-medium transition-colors';
                            $cls    = $active
                                ? "{$base} bg-slate-800 text-white"
                                : "{$base} text-slate-400 hover:bg-slate-800 hover:text-white";
                            return '<a href="' . route($route) . '" class="' . $cls . '">' . e($label) . '</a>';
                        };
                    @endphp

                    {!! $navLink('Dashboard',    'public.dashboard') !!}
                    {!! $navLink('Countries',    'public.countries.index') !!}
                    {!! $navLink('Weather',      'public.weather.index') !!}
                    {!! $navLink('Ports',        'public.ports.index') !!}
                    {!! $navLink('Currency',     'public.currency.index') !!}
                    {!! $navLink('News',         'public.news.index') !!}
                    {!! $navLink('Compare',      'public.compare') !!}
                    {!! $navLink('Visualize',    'public.visualize.index') !!}
                    @auth
                        {!! $navLink('Watchlist', 'public.watchlist.index') !!}
                    @endauth
                </div>

                {{-- Right side --}}
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}"
                           class="hidden sm:inline-flex items-center rounded-md border border-slate-700 bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-300 hover:bg-slate-700 transition-colors">
                            Admin →
                        </a>
                    @else
                        <a href="{{ url('/login') }}"
                           class="rounded-md px-3 py-1.5 text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition-colors">
                            Login
                        </a>
                    @endauth

                    {{-- Mobile hamburger (simple toggle) --}}
                    <button id="mobile-menu-btn"
                            class="md:hidden rounded-md p-2 text-slate-400 hover:bg-slate-800 hover:text-white transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-800 bg-slate-950 px-4 pb-3 pt-2 space-y-1">
            <a href="{{ route('public.dashboard') }}"      class="block rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">Dashboard</a>
            <a href="{{ route('public.countries.index') }}" class="block rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">Countries</a>
            <a href="{{ route('public.weather.index') }}"  class="block rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">Weather</a>
            <a href="{{ route('public.ports.index') }}"    class="block rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">Ports</a>
            <a href="{{ route('public.currency.index') }}" class="block rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">Currency</a>
            <a href="{{ route('public.news.index') }}"     class="block rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">News</a>
            <a href="{{ route('public.compare') }}"        class="block rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">Compare</a>
            <a href="{{ route('public.visualize.index') }}"class="block rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">Visualize</a>
            @auth
                <a href="{{ route('public.watchlist.index') }}" class="block rounded-md px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">Watchlist</a>
            @endauth
        </div>
    </nav>

    {{-- ── Page content ────────────────────────────────────────── --}}
    <main class="flex-1 overflow-y-auto">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <script>
        document.getElementById('mobile-menu-btn')
            .addEventListener('click', function () {
                document.getElementById('mobile-menu').classList.toggle('hidden');
            });
    </script>

    @stack('scripts')
</body>
</html>
