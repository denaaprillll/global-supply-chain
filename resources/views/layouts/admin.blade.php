<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — DaisyRisk')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/daisy-theme.css') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>

<body class="admin-body h-full font-sans antialiased text-slate-700">

    <div class="flex h-full min-h-screen">

        {{-- Sidebar --}}
        @include('partials.sidebar')

        {{-- Main column --}}
        <div class="flex flex-col flex-1 min-w-0">

            {{-- Navbar --}}
            @include('partials.navbar')

            {{-- Page content --}}
            <main class="admin-main flex-1 overflow-y-auto">
                <div class="admin-page-content">

                    {{-- Flash messages --}}
                    @if (session('success'))
                        <div class="dr-alert dr-alert-success mb-4">
                            <span>✅</span> {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="dr-alert dr-alert-danger mb-4">
                            <span>❌</span> {{ session('error') }}
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="dr-alert dr-alert-warning mb-4">
                            <span>⚠️</span> {{ session('warning') }}
                        </div>
                    @endif

                    @yield('content')

                </div>
            </main>

        </div>

    </div>

    @stack('scripts')
</body>
</html>
