@extends('layouts.public')

@section('title', 'Countries - DaisyRisk')

@section('content')
<div style="animation: fadeInUp 0.6s ease-out;">
    {{-- Header --}}
    <section class="mb-2xl">
        <div style="display: flex; flex-direction: column; gap: var(--spacing-lg); margin-bottom: var(--spacing-lg);">
            <div>
                <h1 class="mb-md">Negara-Negara Global</h1>
                <p class="text-muted">Pantau risiko rantai pasokan di 195+ negara</p>
            </div>

            {{-- Search Bar --}}
            <form method="GET" style="display: flex; gap: var(--spacing-md); flex-wrap: wrap;">
                <div style="flex: 1; min-width: 250px;">
                    <input type="text" 
                           name="search" 
                           value="{{ $search }}"
                           placeholder="Cari negara..." 
                           class="dr-input">
                </div>
                <button type="submit" class="dr-btn dr-btn-primary">🔍 Cari</button>
                @if($search)
                    <a href="{{ route('landing.countries') }}" class="dr-btn dr-btn-secondary">Reset</a>
                @endif
            </form>
        </div>
    </section>

    {{-- Countries Grid --}}
    @if($countries->count() > 0)
        <div class="dr-grid dr-grid-4 mb-2xl">
            @foreach($countries as $country)
                <div class="dr-card">
                    <div style="display: flex; align-items: flex-start; gap: var(--spacing-md); margin-bottom: var(--spacing-lg);">
                        {{-- Flag --}}
                        <div style="font-size: 2.5rem; line-height: 1;">
                            {!! $country->flag_emoji ? $country->flag_emoji : '🌍' !!}
                        </div>
                        <div style="flex: 1;">
                            {{-- Risk Badge --}}
                            @php
                                $latestRisk = $country->riskScores->first();
                                $riskScore = $latestRisk?->score ?? 'N/A';
                                if (is_numeric($riskScore)) {
                                    $riskLevel = $riskScore < 33 ? 'low' : ($riskScore < 67 ? 'medium' : 'high');
                                    $riskColor = $riskLevel === 'low' ? 'background: var(--success-bg); color: var(--success);' : 
                                               ($riskLevel === 'medium' ? 'background: var(--warning-bg); color: var(--warning);' : 'background: var(--danger-bg); color: var(--danger);');
                                } else {
                                    $riskColor = 'background: var(--bg-light); color: var(--text-muted);';
                                }
                            @endphp
                            <span class="dr-badge" style="{{ $riskColor }}">
                                @if(is_numeric($riskScore))
                                    {{ round($riskScore) }}/100
                                @else
                                    {{ $riskScore }}
                                @endif
                            </span>
                        </div>
                    </div>

                    {{-- Country Info --}}
                    <h4 style="margin-bottom: var(--spacing-md);">{{ $country->name }}</h4>

                    <div style="space-y: var(--spacing-sm);">
                        <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: var(--spacing-sm);"><span style="font-weight: 600;">Region:</span> {{ $country->region ?? '-' }}</p>
                        <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: var(--spacing-sm);"><span style="font-weight: 600;">Capital:</span> {{ $country->capital ?? '-' }}</p>
                        <p style="font-size: 0.875rem; color: var(--text-muted);"><span style="font-weight: 600;">Code:</span> {{ $country->iso2 }}</p>
                    </div>

                    {{-- CTA --}}
                    <a href="{{ route('user.countries.show', $country->iso2) }}" 
                       style="display: block; margin-top: var(--spacing-lg); color: var(--primary-orange); font-size: 0.875rem; font-weight: 600; transition: var(--transition);">
                        Lihat Detail →
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div style="display: flex; justify-content: center; gap: var(--spacing-sm); flex-wrap: wrap;">
            {{-- Previous Page Link --}}
            @if ($countries->onFirstPage())
                <span style="padding: var(--spacing-md) var(--spacing-lg); border-radius: var(--radius-md); background: var(--bg-light); color: var(--text-subtle);">← Sebelumnya</span>
            @else
                <a href="{{ $countries->previousPageUrl() }}&search={{ $search }}" class="dr-btn dr-btn-secondary">← Sebelumnya</a>
            @endif

            {{-- Pagination Links --}}
            @foreach ($countries->getUrlRange(1, $countries->lastPage()) as $page => $url)
                @if ($page == $countries->currentPage())
                    <span style="padding: var(--spacing-md) var(--spacing-lg); border-radius: var(--radius-md); background: var(--primary-yellow); color: var(--text-dark); font-weight: 600;">{{ $page }}</span>
                @else
                    <a href="{{ $url }}&search={{ $search }}" 
                       style="padding: var(--spacing-md) var(--spacing-lg); border-radius: var(--radius-md); transition: var(--transition);">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($countries->hasMorePages())
                <a href="{{ $countries->nextPageUrl() }}&search={{ $search }}" class="dr-btn dr-btn-secondary">Selanjutnya →</a>
            @else
                <span style="padding: var(--spacing-md) var(--spacing-lg); border-radius: var(--radius-md); background: var(--bg-light); color: var(--text-subtle);">Selanjutnya →</span>
            @endif
        </div>
    @else
        <div class="dr-card text-center" style="padding: var(--spacing-2xl);">
            <div style="font-size: 2.5rem; margin-bottom: var(--spacing-lg);">🔍</div>
            <h3 style="font-size: 1.125rem;">Tidak ada hasil</h3>
            <p class="text-muted" style="margin: var(--spacing-md) 0;">Tidak menemukan negara dengan pencarian "{{ $search }}"</p>
            <a href="{{ route('landing.countries') }}" class="dr-btn dr-btn-primary">Lihat Semua Negara</a>
        </div>
    @endif
</div>

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection
