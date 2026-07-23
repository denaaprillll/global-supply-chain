@extends('layouts.admin')

@section('title', 'Admin Dashboard — DaisyRisk')
@section('page_title', 'Dashboard')

@push('styles')
<style>
/* ── Admin Dashboard — DaisyRisk ────────────────────────────── */

/* Summary stat cards */
.adm-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}
@media (max-width: 1024px) { .adm-stat-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px)  { .adm-stat-grid { grid-template-columns: 1fr; } }

.adm-stat {
    background: #fff;
    border: 1px solid #EDE5C8;
    border-radius: 16px;
    padding: 20px 22px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 2px 10px rgba(212,160,23,0.06);
    transition: box-shadow 0.2s, transform 0.2s;
}
.adm-stat:hover {
    box-shadow: 0 4px 20px rgba(212,160,23,0.14);
    transform: translateY(-2px);
}
.adm-stat-icon {
    width: 52px; height: 52px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; flex-shrink: 0;
}
.adm-stat-icon-amber  { background: linear-gradient(135deg, #FEF3C7, #FDE68A); }
.adm-stat-icon-blue   { background: linear-gradient(135deg, #DBEAFE, #BFDBFE); }
.adm-stat-icon-green  { background: linear-gradient(135deg, #DCFCE7, #BBF7D0); }
.adm-stat-icon-violet { background: linear-gradient(135deg, #EDE9FE, #DDD6FE); }

.adm-stat-num {
    font-size: 28px; font-weight: 900; color: #1A1A2E; line-height: 1;
}
.adm-stat-label {
    font-size: 12px; font-weight: 600; color: #6B7280; margin-top: 3px;
    text-transform: uppercase; letter-spacing: 0.04em;
}
.adm-stat-badge {
    display: inline-block; font-size: 10px; font-weight: 700;
    padding: 2px 7px; border-radius: 99px; margin-top: 5px;
}
.adm-stat-badge-amber  { background: #FEF3C7; color: #B45309; }
.adm-stat-badge-blue   { background: #DBEAFE; color: #1D4ED8; }
.adm-stat-badge-green  { background: #DCFCE7; color: #166534; }
.adm-stat-badge-violet { background: #EDE9FE; color: #6D28D9; }

/* Section header */
.adm-section-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 16px;
}
.adm-section-title {
    font-size: 16px; font-weight: 800; color: #1A1A2E;
    display: flex; align-items: center; gap: 8px;
}
.adm-section-title::before {
    content: '';
    display: inline-block; width: 4px; height: 18px;
    border-radius: 2px;
    background: linear-gradient(135deg, #F59E0B, #D97706);
}

/* Quick management cards */
.adm-mgmt-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}
@media (max-width: 900px) { .adm-mgmt-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px) { .adm-mgmt-grid { grid-template-columns: 1fr; } }

.adm-mgmt-card {
    background: #fff;
    border: 1px solid #EDE5C8;
    border-radius: 18px;
    padding: 24px;
    display: flex; flex-direction: column;
    gap: 12px;
    box-shadow: 0 2px 10px rgba(212,160,23,0.05);
    transition: box-shadow 0.2s, transform 0.2s, border-color 0.2s;
    text-decoration: none;
    position: relative; overflow: hidden;
}
.adm-mgmt-card::after {
    content: '';
    position: absolute; top: 0; left: 0;
    width: 100%; height: 3px;
    background: linear-gradient(90deg, #F59E0B, #FCD34D);
    opacity: 0; transition: opacity 0.2s;
}
.adm-mgmt-card:hover {
    box-shadow: 0 6px 24px rgba(245,158,11,0.15);
    transform: translateY(-3px);
    border-color: #F59E0B;
}
.adm-mgmt-card:hover::after { opacity: 1; }

.adm-mgmt-icon {
    width: 48px; height: 48px;
    border-radius: 13px;
    background: linear-gradient(135deg, #F59E0B, #D97706);
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; color: white;
    box-shadow: 0 3px 10px rgba(245,158,11,0.25);
}
.adm-mgmt-title {
    font-size: 16px; font-weight: 800; color: #1A1A2E; margin: 0;
}
.adm-mgmt-desc {
    font-size: 12.5px; color: #6B7280; line-height: 1.5; flex: 1;
}
.adm-mgmt-features {
    list-style: none; padding: 0; margin: 0;
    display: flex; flex-direction: column; gap: 4px;
}
.adm-mgmt-features li {
    font-size: 11.5px; color: #4B5563;
    display: flex; align-items: center; gap: 6px;
}
.adm-mgmt-features li::before {
    content: '✓';
    color: #F59E0B; font-weight: 800; font-size: 11px;
}
.adm-mgmt-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; border-radius: 10px;
    font-size: 12.5px; font-weight: 700;
    background: linear-gradient(135deg, #F59E0B, #D97706);
    color: #fff; text-decoration: none;
    border: none; cursor: pointer;
    transition: all 0.2s; width: fit-content;
    margin-top: 4px;
}
.adm-mgmt-btn:hover {
    background: linear-gradient(135deg, #D97706, #B45309);
    box-shadow: 0 3px 12px rgba(245,158,11,0.3);
    transform: translateY(-1px);
}

/* Recent Activity */
.adm-activity-card {
    background: #fff;
    border: 1px solid #EDE5C8;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(212,160,23,0.05);
    margin-bottom: 24px;
}
.adm-activity-header {
    padding: 16px 22px;
    background: linear-gradient(135deg, rgba(254,243,199,0.5), #fff);
    border-bottom: 1px solid #EDE5C8;
    display: flex; align-items: center; justify-content: space-between;
}
.adm-activity-title {
    font-size: 14px; font-weight: 800; color: #1A1A2E;
    display: flex; align-items: center; gap: 8px;
}
.adm-activity-body { padding: 20px 22px; }
.adm-activity-placeholder {
    text-align: center; padding: 28px 0;
    color: #9CA3AF;
}
.adm-activity-placeholder .ph-icon { font-size: 2.5rem; margin-bottom: 10px; opacity: 0.4; }
.adm-activity-placeholder p { font-size: 13px; }

/* Quick data insights (replaces old bottom tables) */
.adm-insights-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 16px;
    margin-bottom: 28px;
}
@media (max-width: 900px) { .adm-insights-grid { grid-template-columns: 1fr; } }

.adm-insight-card {
    background: #fff;
    border: 1px solid #EDE5C8;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(212,160,23,0.05);
}
.adm-insight-header {
    padding: 14px 20px;
    background: linear-gradient(135deg, rgba(254,243,199,0.4), #fff);
    border-bottom: 1px solid #EDE5C8;
    display: flex; align-items: center; justify-content: space-between;
}
.adm-insight-header-title {
    font-size: 13px; font-weight: 700; color: #1A1A2E;
    display: flex; align-items: center; gap: 6px;
}
.adm-insight-link {
    font-size: 11px; color: #F59E0B; font-weight: 600;
    text-decoration: none;
    transition: color 0.15s;
}
.adm-insight-link:hover { color: #B45309; }
.adm-insight-body { padding: 0; }
.adm-insight-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 11px 20px;
    border-bottom: 1px solid #F9F5EC;
    font-size: 13px;
    transition: background 0.12s;
}
.adm-insight-row:last-child { border-bottom: none; }
.adm-insight-row:hover { background: #FAFAF5; }
.adm-insight-row-left { color: #1E293B; font-weight: 500; display: flex; align-items: center; gap: 8px; }
.adm-insight-row-right { color: #6B7280; font-size: 12px; text-align: right; }

/* Risk badge */
.rbadge {
    display: inline-block; font-size: 10px; font-weight: 700;
    padding: 2px 8px; border-radius: 99px;
}
.rbadge-critical { background: #FEE2E2; color: #991B1B; }
.rbadge-high     { background: #FFEDD5; color: #9A3412; }
.rbadge-medium   { background: #FFFBEB; color: #92400E; }
.rbadge-low      { background: #DCFCE7; color: #166534; }
</style>
@endpush

@section('content')

{{-- ── Page Header ──────────────────────────────────────────── --}}
<div class="mb-7 flex items-center justify-between flex-wrap gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-800 leading-tight">
            Admin <span style="color:#F59E0B;">Dashboard</span>
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Welcome back, <strong class="text-slate-700">{{ Auth::user()->name }}</strong>
            · {{ now()->format('l, d F Y') }}
        </p>
    </div>
    <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-700"
              style="background:#FEF3C7; color:#B45309; font-weight:700; border:1px solid #FDE68A;">
            🛡️ Administrator
        </span>
    </div>
</div>

{{-- ── Summary Cards ────────────────────────────────────────── --}}
<div class="adm-stat-grid">

    {{-- Total Users --}}
    <div class="adm-stat">
        <div class="adm-stat-icon adm-stat-icon-amber">👤</div>
        <div>
            @php $totalUsers = \App\Models\User::count(); @endphp
            <div class="adm-stat-num">{{ number_format($totalUsers) }}</div>
            <div class="adm-stat-label">Registered Users</div>
            <span class="adm-stat-badge adm-stat-badge-amber">Active accounts</span>
        </div>
    </div>

    {{-- Total Ports --}}
    <div class="adm-stat">
        <div class="adm-stat-icon adm-stat-icon-blue">⚓</div>
        <div>
            <div class="adm-stat-num">{{ number_format($stats['ports']) }}</div>
            <div class="adm-stat-label">Sea Ports</div>
            <span class="adm-stat-badge adm-stat-badge-blue">Global dataset</span>
        </div>
    </div>

    {{-- Total Articles --}}
    <div class="adm-stat">
        <div class="adm-stat-icon adm-stat-icon-green">📰</div>
        <div>
            @php $totalArticles = \App\Models\Article::count(); @endphp
            <div class="adm-stat-num">{{ number_format($totalArticles) }}</div>
            <div class="adm-stat-label">Total Articles</div>
            <span class="adm-stat-badge adm-stat-badge-green">News & analysis</span>
        </div>
    </div>

    {{-- Total Countries --}}
    <div class="adm-stat">
        <div class="adm-stat-icon adm-stat-icon-violet">🌍</div>
        <div>
            <div class="adm-stat-num">{{ number_format($stats['countries']) }}</div>
            <div class="adm-stat-label">Active Countries</div>
            <span class="adm-stat-badge adm-stat-badge-violet">Monitored</span>
        </div>
    </div>

</div>

{{-- ── Quick Management ─────────────────────────────────────── --}}
<div class="adm-section-header">
    <div class="adm-section-title">Quick Management</div>
</div>

<div class="adm-mgmt-grid">

    {{-- User Management --}}
    <div class="adm-mgmt-card">
        <div class="adm-mgmt-icon">👤</div>
        <div>
            <h3 class="adm-mgmt-title">User Management</h3>
            <p class="adm-mgmt-desc">Manage all registered user accounts in the DaisyRisk platform.</p>
        </div>
        <ul class="adm-mgmt-features">
            <li>View and search registered users</li>
            <li>Edit user information</li>
            <li>Deactivate or block accounts</li>
            <li>Assign roles and permissions</li>
        </ul>
        <a href="{{ route('admin.countries.index') }}" class="adm-mgmt-btn">
            👤 View Users
        </a>
    </div>

    {{-- Port Dataset --}}
    <div class="adm-mgmt-card">
        <div class="adm-mgmt-icon">⚓</div>
        <div>
            <h3 class="adm-mgmt-title">Port Dataset</h3>
            <p class="adm-mgmt-desc">Manage the global port database that powers supply chain intelligence.</p>
        </div>
        <ul class="adm-mgmt-features">
            <li>Add and edit port records</li>
            <li>Sync latest port data</li>
            <li>Import / export dataset</li>
            <li>Monitor port status & risk</li>
        </ul>
        <a href="{{ route('admin.ports.index') }}" class="adm-mgmt-btn">
            ⚓ Manage Ports
        </a>
    </div>

    {{-- News & Analysis --}}
    <div class="adm-mgmt-card">
        <div class="adm-mgmt-icon">📰</div>
        <div>
            <h3 class="adm-mgmt-title">News & Analysis</h3>
            <p class="adm-mgmt-desc">Publish and manage supply chain news, analysis, and intelligence articles.</p>
        </div>
        <ul class="adm-mgmt-features">
            <li>Create and edit articles</li>
            <li>Publish or schedule drafts</li>
            <li>Manage categories & tags</li>
            <li>Track article engagement</li>
        </ul>
        {{-- Placeholder: route admin.articles not yet defined --}}
        <a href="{{ route('admin.countries.index') }}" class="adm-mgmt-btn">
            📰 Manage Articles
        </a>
    </div>

</div>

{{-- ── Data Insights + Recent Activity ─────────────────────── --}}
<div class="adm-section-header">
    <div class="adm-section-title">Data Insights</div>
    <a href="{{ route('admin.risk_scores.index') }}" class="adm-insight-link" style="font-size:12px;">
        View Risk Scores →
    </a>
</div>

<div class="adm-insights-grid">

    {{-- Top Risk Countries Table --}}
    <div class="adm-insight-card">
        <div class="adm-insight-header">
            <div class="adm-insight-header-title">⚠️ Top Risk Countries</div>
            <a href="{{ route('admin.countries.index') }}" class="adm-insight-link">View all →</a>
        </div>
        <div class="adm-insight-body">
            @if($topRisk->isEmpty())
                <div style="padding:24px;text-align:center;color:#9CA3AF;font-size:13px;">
                    No risk data yet.
                </div>
            @else
                @foreach($topRisk->take(7) as $score)
                    <div class="adm-insight-row">
                        <div class="adm-insight-row-left">
                            @if($score->country?->flag_url)
                                <img src="{{ $score->country->flag_url }}"
                                     alt="" style="width:18px;height:13px;object-fit:cover;border-radius:2px;">
                            @endif
                            <span>{{ $score->country?->name ?? '—' }}</span>
                        </div>
                        <div class="adm-insight-row-right" style="display:flex;align-items:center;gap:10px;">
                            <span style="font-weight:700;color:#1E293B;">
                                {{ number_format($score->total_score, 1) }}
                            </span>
                            @php $rl = strtolower($score->risk_level ?? 'low'); @endphp
                            <span class="rbadge rbadge-{{ $rl }}">{{ ucfirst($rl) }}</span>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="adm-insight-card">
        <div class="adm-insight-header">
            <div class="adm-insight-header-title">🕐 Recent Activity</div>
        </div>
        <div class="adm-insight-body">

            {{-- Show recent disasters as proxy activity --}}
            @if($recentDisasters->isEmpty() && $recentWeather->isEmpty())
                <div class="adm-activity-placeholder">
                    <div class="ph-icon">📋</div>
                    <p>No recent activity.</p>
                </div>
            @else
                {{-- Recent disasters as activity feed --}}
                @foreach($recentDisasters->take(3) as $d)
                    <div class="adm-insight-row">
                        <div class="adm-insight-row-left" style="flex-direction:column;align-items:flex-start;gap:2px;">
                            <span style="font-size:12px;font-weight:600;color:#1E293B;">
                                🌋 {{ Str::limit($d->place ?? 'Unknown', 30) }}
                            </span>
                            <span style="font-size:10px;color:#9CA3AF;">
                                M{{ number_format($d->magnitude, 1) }} · {{ $d->occurred_at?->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                @endforeach

                {{-- Recent weather as activity --}}
                @foreach($recentWeather->take(3) as $w)
                    <div class="adm-insight-row">
                        <div class="adm-insight-row-left" style="flex-direction:column;align-items:flex-start;gap:2px;">
                            <span style="font-size:12px;font-weight:600;color:#1E293B;">
                                🌤 {{ $w->country?->name ?? $w->city ?? 'Unknown' }}
                            </span>
                            <span style="font-size:10px;color:#9CA3AF;">
                                {{ $w->weather_status }} · {{ $w->temperature }}°C
                            </span>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

</div>

{{-- ── System Status Ribbon ─────────────────────────────────── --}}
<div style="background:#fff;border:1px solid #EDE5C8;border-radius:14px;
            padding:16px 22px;display:flex;align-items:center;
            justify-content:space-between;flex-wrap:wrap;gap:12px;
            box-shadow:0 2px 8px rgba(212,160,23,0.05);">
    <div style="display:flex;align-items:center;gap:8px;">
        <div style="width:8px;height:8px;border-radius:50%;background:#10B981;
                    box-shadow:0 0 0 3px rgba(16,185,129,0.2);"></div>
        <span style="font-size:12px;font-weight:700;color:#1A1A2E;">System Operational</span>
        <span style="font-size:11px;color:#6B7280;">· All services running normally</span>
    </div>
    <div style="display:flex;gap:20px;flex-wrap:wrap;">
        <div style="text-align:center;">
            <div style="font-size:15px;font-weight:800;color:#F59E0B;">
                {{ number_format($stats['high_risk']) }}
            </div>
            <div style="font-size:10px;color:#9CA3AF;font-weight:600;">HIGH RISK</div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:15px;font-weight:800;color:#EF4444;">
                {{ number_format($stats['weather_alerts']) }}
            </div>
            <div style="font-size:10px;color:#9CA3AF;font-weight:600;">STORM ALERTS</div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:15px;font-weight:800;color:#F97316;">
                {{ number_format($stats['disasters']) }}
            </div>
            <div style="font-size:10px;color:#9CA3AF;font-weight:600;">DISASTERS (30D)</div>
        </div>
        <div style="text-align:center;">
            <div style="font-size:15px;font-weight:800;color:#8B5CF6;">
                {{ number_format($stats['economies']) }}
            </div>
            <div style="font-size:10px;color:#9CA3AF;font-weight:600;">ECONOMIES</div>
        </div>
    </div>
</div>

@endsection
