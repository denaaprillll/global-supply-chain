@extends('layouts.admin')

@section('title', 'Ports — Global Supply Chain')
@section('page_title', 'Ports')

@section('content')

{{-- ── Flash messages ──────────────────────────────────────── --}}
@if(session('success'))
    <div class="mb-5 flex items-center gap-3 rounded-lg border border-emerald-700 bg-emerald-900/40 px-4 py-3 text-sm text-emerald-300">
        <span>✓</span> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-5 flex items-center gap-3 rounded-lg border border-red-700 bg-red-900/40 px-4 py-3 text-sm text-red-300">
        <span>✗</span> {{ session('error') }}
    </div>
@endif

{{-- ── Header ──────────────────────────────────────────────── --}}
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-white">Sea Ports</h1>
        <p class="mt-1 text-sm text-slate-400">World Port Index dataset — {{ number_format($stats['total']) }} ports loaded.</p>
    </div>

    <form method="POST" action="{{ route('admin.ports.sync') }}">
        @csrf
        <button type="submit"
                class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white shadow transition hover:bg-sky-500 active:scale-95">
            <span>🔄</span> Sync Ports
        </button>
    </form>
</div>

{{-- ── Stat cards ───────────────────────────────────────────── --}}
<div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
    <div class="rounded-xl border border-slate-700 bg-slate-800 px-5 py-4">
        <p class="text-2xl font-bold text-white">{{ number_format($stats['total']) }}</p>
        <p class="mt-0.5 text-xs text-slate-400">Total Ports</p>
    </div>
    <div class="rounded-xl border border-emerald-800 bg-slate-800 px-5 py-4">
        <p class="text-2xl font-bold text-emerald-400">{{ number_format($stats['open']) }}</p>
        <p class="mt-0.5 text-xs text-slate-400">Open</p>
    </div>
    <div class="rounded-xl border border-orange-800 bg-slate-800 px-5 py-4">
        <p class="text-2xl font-bold text-orange-400">{{ number_format($stats['congested']) }}</p>
        <p class="mt-0.5 text-xs text-slate-400">Congested</p>
    </div>
    <div class="rounded-xl border border-red-800 bg-slate-800 px-5 py-4">
        <p class="text-2xl font-bold text-red-400">{{ number_format($stats['closed']) }}</p>
        <p class="mt-0.5 text-xs text-slate-400">Closed</p>
    </div>
</div>

{{-- ── Filters ──────────────────────────────────────────────── --}}
<form method="GET" action="{{ route('admin.ports.index') }}"
      class="mb-5 flex flex-wrap items-end gap-3">

    <div class="flex-1 min-w-48">
        <label class="mb-1 block text-xs text-slate-400">Search</label>
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Port name, code, city…"
               class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
    </div>

    <div class="w-36">
        <label class="mb-1 block text-xs text-slate-400">Status</label>
        <select name="status"
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
            <option value="">All statuses</option>
            @foreach(['Open','Limited','Congested','Closed'] as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>

    <div class="w-48">
        <label class="mb-1 block text-xs text-slate-400">Country</label>
        <select name="country_id"
                class="w-full rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-sm text-white focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500">
            <option value="">All countries</option>
            @foreach($countries as $c)
                <option value="{{ $c->id }}" @selected((int) $countryId === $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit"
            class="rounded-lg bg-slate-700 px-4 py-2 text-sm font-medium text-white hover:bg-slate-600 transition-colors">
        Filter
    </button>

    @if($search || $status || $countryId)
        <a href="{{ route('admin.ports.index') }}"
           class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-400 hover:text-white transition-colors">
            Clear
        </a>
    @endif
</form>

{{-- ── Table ────────────────────────────────────────────────── --}}
<div class="overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-800 bg-slate-950 text-xs font-semibold uppercase tracking-wider text-slate-400">
                <tr>
                    <th class="px-5 py-3">Port Code</th>
                    <th class="px-5 py-3">Port Name</th>
                    <th class="px-5 py-3">City</th>
                    <th class="px-5 py-3">Country</th>
                    <th class="px-5 py-3 text-right">Coordinates</th>
                    <th class="px-5 py-3 text-center">Status</th>
                    <th class="px-5 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($ports as $port)
                    <tr class="transition-colors hover:bg-slate-800/50">
                        <td class="px-5 py-3 font-mono text-xs text-emerald-400">{{ $port->port_code }}</td>
                        <td class="px-5 py-3 font-medium text-white">{{ $port->port_name }}</td>
                        <td class="px-5 py-3 text-slate-300">{{ $port->city ?: '—' }}</td>
                        <td class="px-5 py-3 text-slate-400">
                            {{ $port->country?->name ?? '—' }}
                        </td>
                        <td class="px-5 py-3 text-right font-mono text-xs text-slate-400">
                            @if($port->latitude !== null && $port->longitude !== null)
                                {{ number_format($port->latitude, 4) }},
                                {{ number_format($port->longitude, 4) }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-5 py-3 text-center">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $port->status_color }}">
                                {{ $port->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <a href="{{ route('admin.ports.show', $port) }}"
                               class="text-xs text-sky-400 hover:text-sky-300 transition-colors">
                                View →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                            No ports found.
                            @if(!$stats['total'])
                                Run <code class="text-slate-400">php artisan countries:sync --ports</code> to import data.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── Pagination ───────────────────────────────────────────── --}}
@if($ports->hasPages())
    <div class="mt-4">
        {{ $ports->links() }}
    </div>
@endif

@endsection
