@extends('layouts.public')

@section('title', 'Ports - DaisyRisk')

@section('content')
<div style="animation: fadeInUp 0.6s ease-out;">
    {{-- Header --}}
    <section class="mb-2xl">
        <div>
            <h1 class="mb-md">Pelabuhan Global</h1>
            <p class="text-muted mb-lg">Jelajahi 1,200+ pelabuhan internasional</p>
        </div>

        {{-- Search & Filter --}}
        <form method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-md);">
            {{-- Search --}}
            <div>
                <input type="text" 
                       name="search" 
                       value="{{ $search }}"
                       placeholder="Cari pelabuhan..." 
                       class="dr-input">
            </div>

            {{-- Country Filter --}}
            <div>
                <select name="country" class="dr-input">
                    <option value="">Semua Negara</option>
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}" @selected($selectedCountry === (string)$country->id)>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status Filter --}}
            <div>
                <select name="status" class="dr-input">
                    <option value="">Semua Status</option>
                    <option value="Open" @selected($selectedStatus === 'Open')>Open</option>
                    <option value="Limited" @selected($selectedStatus === 'Limited')>Limited</option>
                    <option value="Congested" @selected($selectedStatus === 'Congested')>Congested</option>
                    <option value="Closed" @selected($selectedStatus === 'Closed')>Closed</option>
                </select>
            </div>

            {{-- Submit --}}
            <div style="display: flex; gap: var(--spacing-md);">
                <button type="submit" class="dr-btn dr-btn-primary" style="flex: 1;">🔍 Filter</button>
                @if($search || $selectedCountry || $selectedStatus)
                    <a href="{{ route('landing.ports') }}" class="dr-btn dr-btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </section>

    {{-- Ports Table --}}
    @if($ports->count() > 0)
        <div style="overflow-x: auto; margin-bottom: var(--spacing-2xl);">
            <table class="dr-table">
                <thead>
                    <tr style="background: var(--bg-light);">
                        <th>Port Name</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Status</th>
                        <th>Coordinates</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ports as $port)
                        <tr>
                            <td style="font-weight: 700;">{{ $port->port_name }}</td>
                            <td class="text-muted">{{ $port->city ?? '-' }}</td>
                            <td class="text-muted">{{ $port->country->name ?? '-' }}</td>
                            <td>
                                @php
                                    $statusColor = match($port->status ?? 'Open') {
                                        'Open' => 'background: var(--success-bg); color: var(--success);',
                                        'Limited' => 'background: var(--warning-bg); color: var(--warning);',
                                        'Congested' => 'background: #FED7AA; color: #D97706;',
                                        'Closed' => 'background: var(--danger-bg); color: var(--danger);',
                                        default => 'background: var(--bg-light); color: var(--text-muted);'
                                    };
                                    $statusLabel = $port->status ?? 'Unknown';
                                @endphp
                                <span class="dr-badge" style="{{ $statusColor }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="text-muted" style="font-size: 0.875rem;">
                                @if($port->latitude && $port->longitude)
                                    {{ round($port->latitude, 2) }}°, {{ round($port->longitude, 2) }}°
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('user.ports.show', $port->id) }}" 
                                   style="color: var(--primary-orange); font-weight: 600; transition: var(--transition);">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div style="display: flex; justify-content: center; gap: var(--spacing-sm); flex-wrap: wrap;">
            @if ($ports->onFirstPage())
                <span style="padding: var(--spacing-md) var(--spacing-lg); border-radius: var(--radius-md); background: var(--bg-light); color: var(--text-subtle);">← Sebelumnya</span>
            @else
                <a href="{{ $ports->previousPageUrl() }}&search={{ $search }}&country={{ $selectedCountry }}&status={{ $selectedStatus }}" 
                   class="dr-btn dr-btn-secondary">← Sebelumnya</a>
            @endif

            @foreach ($ports->getUrlRange(1, $ports->lastPage()) as $page => $url)
                @if ($page == $ports->currentPage())
                    <span style="padding: var(--spacing-md) var(--spacing-lg); border-radius: var(--radius-md); background: var(--primary-yellow); color: var(--text-dark); font-weight: 600;">{{ $page }}</span>
                @else
                    <a href="{{ $url }}&search={{ $search }}&country={{ $selectedCountry }}&status={{ $selectedStatus }}" 
                       style="padding: var(--spacing-md) var(--spacing-lg); border-radius: var(--radius-md); transition: var(--transition);">{{ $page }}</a>
                @endif
            @endforeach

            @if ($ports->hasMorePages())
                <a href="{{ $ports->nextPageUrl() }}&search={{ $search }}&country={{ $selectedCountry }}&status={{ $selectedStatus }}" 
                   class="dr-btn dr-btn-secondary">Selanjutnya →</a>
            @else
                <span style="padding: var(--spacing-md) var(--spacing-lg); border-radius: var(--radius-md); background: var(--bg-light); color: var(--text-subtle);">Selanjutnya →</span>
            @endif
        </div>
    @else
        <div class="dr-card text-center" style="padding: var(--spacing-2xl);">
            <div style="font-size: 2.5rem; margin-bottom: var(--spacing-lg);">⚓</div>
            <h3 style="font-size: 1.125rem;">Tidak ada hasil</h3>
            <p class="text-muted" style="margin: var(--spacing-md) 0;">Tidak menemukan pelabuhan dengan kriteria pencarian</p>
            <a href="{{ route('landing.ports') }}" class="dr-btn dr-btn-primary">Lihat Semua Pelabuhan</a>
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
