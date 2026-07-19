<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Global Supply Chain Risk Intelligence')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full font-sans antialiased text-slate-100">

    <div class="flex h-full min-h-screen">

        {{-- Sidebar --}}
        @include('partials.sidebar')

        {{-- Main column --}}
        <div class="flex flex-col flex-1 min-w-0">

            {{-- Navbar --}}
            @include('partials.navbar')

            {{-- Page content --}}
            <main class="flex-1 overflow-y-auto bg-slate-900 p-6">

                {{-- Flash messages --}}
                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-emerald-500/20 border border-emerald-500/40 px-4 py-3 text-emerald-300 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-lg bg-red-500/20 border border-red-500/40 px-4 py-3 text-red-300 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </main>

        </div>

    </div>

</body>
</html>
