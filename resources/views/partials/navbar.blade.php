{{-- Top navbar --}}
<header class="flex items-center justify-between h-14 px-6 bg-slate-950 border-b border-slate-800 shrink-0">

    {{-- Page title slot --}}
    <h1 class="text-sm font-semibold text-slate-200">
        @yield('page_title', 'Dashboard')
    </h1>

    {{-- Right side --}}
    <div class="flex items-center gap-4">

        {{-- Notification bell (placeholder) --}}
        <button type="button" class="text-slate-400 hover:text-white transition-colors text-lg leading-none">
            🔔
        </button>

        {{-- User avatar placeholder --}}
        <div class="flex items-center gap-2 text-sm text-slate-400">
            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-slate-700 text-white text-xs font-bold">
                A
            </span>
            <span>Admin</span>
        </div>

    </div>

</header>
