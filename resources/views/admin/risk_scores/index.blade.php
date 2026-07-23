@extends('layouts.admin')

@section('title', 'Risk Scores — Global Supply Chain')
@section('page_title', 'Risk Scores')

@section('content')

{{-- ── Header ──────────────────────────────────────────────────── --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-lg font-semibold text-white">Country Risk Scores</h2>
        <p class="text-sm text-slate-400 mt-0.5">Latest calculated risk score per country.</p>
    </div>
</div>

{{-- ── Filters ──────────────────────────────────────────────────── --}}
<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Search country…"
           class="rounded-lg bg-slate-800 border border-slate-700 px-4 py-2 text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-sky-500 min-w-[200px]">
    <select name="risk_level"
            class="rounded-lg bg-slate-800 border border-slate-700 px-4 py-2 text-sm text-slate-200 focus:outline-none focus:ring-2 focus:ring-sky-500">
        <option value="">All Levels</option>
        @foreach($levels as $level)
            <option value="{{ $level }}" {{ request('risk_level') === $level ? 'selected' : '' }}>
                {{ $level }}
            </option>
        @endforeach
    </select>
    <button type="submit"
            class="rounded-lg bg-slate-700 hover:bg-slate-600 px-4 py-2 text-sm font-medium text-white transition-colors">
        Filter
    </button>
    @if(request()->hasAny(['search', 'risk_level']))
        <a href="{{ route('admin.risk_scores.index') }}"
           class="rounded-lg bg-slate-700 hover:bg-slate-600 px-4 py-2 text-sm font-medium text-slate-300 transition-colors">
            Clear
        </a>
    @endif
</form>

{{-- ── Table ────────────────────────────────────────────────────── --}}
<div class="rounded-xl bg-slate-800 border border-slate-700 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="text-xs text-slate-500 uppercase tracking-wider border-b border-slate-700 bg-slate-800/80">
                    <th class="px-5 py-3 text-left font-medium">Country</th>
                    <th class="px-5 py-3 text-right font-medium">Total</th>
                    <th class="px-5 py-3 text-right font-medium">Currency</th>
                    <th class="px-5 py-3 text-right font-medium">Weather</th>
                    <th class="px-5 py-3 text-right font-medium">Disaster</th>
                    <th class="px-5 py-3 text-right font-medium">Economy</th>
                    <th class="px-5 py-3 text-center font-medium">Level</th>
                    <th class="px-5 py-3 text-left font-medium">Calculated</th>
                    <th class="px-2 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50">
                @forelse($scores as $score)
                    <tr class="hover:bg-slate-700/30 transition-colors">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                @if($score->country?->flag_url)
                                    <img src="{{ $score->country->flag_url }}" alt=""
                                         class="w-5 h-3.5 object-cover rounded-sm shrink-0">
                                @endif
                                <a href="{{ route('admin.risk_scores.show', $score->country) }}"
                                   class="font-medium text-slate-200 hover:text-sky-400 transition-colors">
                                    {{ $score->country?->name ?? '—' }}
                                </a>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-right font-mono font-bold text-white">
                            {{ number_format($score->total_score, 1) }}
                        </td>
                        <td class="px-5 py-3 text-right font-mono text-slate-400 text-xs">
                            {{ number_format($score->currency_score ?? 0, 0) }}
                        </td>
                        <td class="px-5 py-3 text-right font-mono text-slate-400 text-xs">
                            {{ number_format($score->weather_score ?? 0, 0) }}
                        </td>
                        <td class="px-5 py-3 text-right font-mono text-slate-400 text-xs">
                            {{ number_format($score->disaster_score ?? 0, 0) }}
                        </td>
                        <td class="px-5 py-3 text-right font-mono text-slate-400 text-xs">
                            {{ number_format($score->economy_score ?? 0, 0) }}
                        </td>
                        <td class="px-5 py-3 text-center">
                            @include('partials.risk-badge', ['level' => $score->risk_level])
                        </td>
                        <td class="px-5 py-3 text-slate-500 text-xs">
                            {{ $score->calculated_at?->format('Y-m-d H:i') ?? '—' }}
                        </td>
                        <td class="px-2 py-3">
                            <a href="{{ route('admin.risk_scores.show', $score->country) }}"
                               class="text-slate-500 hover:text-sky-400 transition-colors text-xs px-2">
                                Detail →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-5 py-12 text-center text-slate-500 text-sm">
                            No risk scores yet.
                            Run <code class="text-slate-400">php artisan countries:sync --risk</code> to calculate.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($scores->hasPages())
        <div class="px-5 py-4 border-t border-slate-700">
            {{ $scores->links() }}
        </div>
    @endif
</div>

@endsection
