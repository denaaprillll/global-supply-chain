@extends('layouts.admin')

@section('title', $port->port_name . ' — Ports')
@section('page_title', 'Port Detail')

@section('content')

{{-- ── Back link ────────────────────────────────────────────── --}}
<div class="mb-5">
    <a href="{{ route('admin.ports.index') }}"
       class="inline-flex items-center gap-1 text-sm text-sky-400 hover:text-sky-300 transition-colors">
        ← Back to Ports
    </a>
</div>

{{-- ── Header card ─────────────────────────────────────────── --}}
<div class="mb-6 rounded-xl border border-slate-700 bg-slate-800 px-6 py-5">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <p class="font-mono text-xs text-emerald-400 mb-1">{{ $port->port_code }}</p>
            <h1 class="text-2xl font-bold text-white">{{ $port->port_name }}</h1>
            @if($port->city)
                <p class="mt-1 text-sm text-slate-400">{{ $port->city }}</p>
            @endif
        </div>
        <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold ring-1 ring-inset {{ $port->status_color }}">
            {{ $port->status }}
        </span>
    </div>
</div>

{{-- ── Detail grid ─────────────────────────────────────────── --}}
<div class="grid grid-cols-1 gap-6 md:grid-cols-2">

    {{-- Info --}}
    <div class="rounded-xl border border-slate-700 bg-slate-800">
        <div class="border-b border-slate-700 px-5 py-4">
            <h2 class="text-sm font-semibold text-white">Port Information</h2>
        </div>
        <dl class="divide-y divide-slate-700/50 text-sm">
            <div class="flex justify-between px-5 py-3">
                <dt class="text-slate-400">Port Code</dt>
                <dd class="font-mono text-emerald-400">{{ $port->port_code }}</dd>
            </div>
            <div class="flex justify-between px-5 py-3">
                <dt class="text-slate-400">Country</dt>
                <dd class="text-white">
                    @if($port->country)
                        <a href="{{ route('admin.countries.show', $port->country) }}"
                           class="text-sky-400 hover:text-sky-300 transition-colors">
                            {{ $port->country->name }}
                        </a>
                    @else
                        <span class="text-slate-500">Unknown</span>
                    @endif
                </dd>
            </div>
            <div class="flex justify-between px-5 py-3">
                <dt class="text-slate-400">City</dt>
                <dd class="text-white">{{ $port->city ?: '—' }}</dd>
            </div>
            <div class="flex justify-between px-5 py-3">
                <dt class="text-slate-400">Status</dt>
                <dd>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $port->status_color }}">
                        {{ $port->status }}
                    </span>
                </dd>
            </div>
            <div class="flex justify-between px-5 py-3">
                <dt class="text-slate-400">Capacity</dt>
                <dd class="text-white">{{ $port->capacity ? number_format($port->capacity) . ' TEU' : '—' }}</dd>
            </div>
            <div class="flex justify-between px-5 py-3">
                <dt class="text-slate-400">Congestion Level</dt>
                <dd class="text-white">
                    @if($port->congestion_level !== null)
                        {{ $port->congestion_level }}% — {{ $port->congestion_label }}
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="flex justify-between px-5 py-3">
                <dt class="text-slate-400">Source</dt>
                <dd class="text-slate-400">{{ $port->source ?: '—' }}</dd>
            </div>
            <div class="flex justify-between px-5 py-3">
                <dt class="text-slate-400">Last Updated</dt>
                <dd class="text-slate-400">{{ $port->updated_at?->diffForHumans() }}</dd>
            </div>
        </dl>
    </div>

    {{-- Coordinates / Map --}}
    <div class="rounded-xl border border-slate-700 bg-slate-800">
        <div class="border-b border-slate-700 px-5 py-4">
            <h2 class="text-sm font-semibold text-white">Location</h2>
        </div>

        <dl class="divide-y divide-slate-700/50 text-sm">
            <div class="flex justify-between px-5 py-3">
                <dt class="text-slate-400">Latitude</dt>
                <dd class="font-mono text-white">
                    {{ $port->latitude !== null ? number_format($port->latitude, 6) : '—' }}
                </dd>
            </div>
            <div class="flex justify-between px-5 py-3">
                <dt class="text-slate-400">Longitude</dt>
                <dd class="font-mono text-white">
                    {{ $port->longitude !== null ? number_format($port->longitude, 6) : '—' }}
                </dd>
            </div>
        </dl>

        @if($port->latitude !== null && $port->longitude !== null)
            <div class="px-5 pb-5 pt-4">
                <a href="https://www.openstreetmap.org/?mlat={{ $port->latitude }}&mlon={{ $port->longitude }}&zoom=12"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-600 px-4 py-2 text-sm text-sky-400 hover:border-sky-500 hover:text-sky-300 transition-colors">
                    🗺 View on OpenStreetMap →
                </a>
            </div>
        @endif
    </div>

</div>

{{-- ── Description ─────────────────────────────────────────── --}}
@if($port->description)
    <div class="mt-6 rounded-xl border border-slate-700 bg-slate-800 px-5 py-5">
        <h2 class="mb-3 text-sm font-semibold text-white">Description</h2>
        <p class="text-sm leading-relaxed text-slate-300">{{ $port->description }}</p>
    </div>
@endif

@endsection
