@extends('layouts.user')

@section('title', 'News Intelligence')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">
@endpush

@section('content')

{{-- Flower Decorations --}}
<div class="flower-decorations">
    <div class="flower-left">
        <img src="{{ asset('assets/bunga1.png') }}" alt="Decorative Flower">
    </div>
    <div class="flower-right">
        <img src="{{ asset('assets/bunga2.png') }}" alt="Decorative Flower">
    </div>
</div>

<div class="dashboard-content">
    {{-- ── Header ─────────────────────────────────────────────────── --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-800">
            News <span class="text-amber-600">Intelligence</span>
        </h1>
        <p class="mt-2 text-slate-600">Global logistics, trade, and economy news with sentiment analysis.</p>
    </div>

    {{-- ── Sentiment Stats ──────────────────────────────────────────── --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="stat-card-glass border-emerald-200 group">
            <div class="mb-2 flex items-center justify-between">
                <span class="text-2xl leading-none">📈</span>
            </div>
            <p class="text-3xl font-bold text-emerald-600">{{ $stats['positive_pct'] ?? 0 }}%</p>
            <p class="mt-1 text-sm text-slate-600">Positive News</p>
        </div>
        <div class="stat-card-glass border-slate-200 group">
            <div class="mb-2 flex items-center justify-between">
                <span class="text-2xl leading-none">➖</span>
            </div>
            <p class="text-3xl font-bold text-slate-600">{{ $stats['neutral_pct'] ?? 0 }}%</p>
            <p class="mt-1 text-sm text-slate-600">Neutral News</p>
        </div>
        <div class="stat-card-glass border-red-200 group">
            <div class="mb-2 flex items-center justify-between">
                <span class="text-2xl leading-none">📉</span>
            </div>
            <p class="text-3xl font-bold text-red-600">{{ $stats['negative_pct'] ?? 0 }}%</p>
            <p class="mt-1 text-sm text-slate-600">Negative News</p>
        </div>
    </div>

    {{-- ── News List ────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 md:grid-cols-2">
        @foreach($news ?? [] as $article)
            <div class="widget-card hover:shadow-lg transition-shadow">
                @if($article->image_url)
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-48 w-full object-cover rounded-t-lg">
                @else
                    <div class="h-48 w-full bg-slate-100 flex items-center justify-center rounded-t-lg">
                        <span class="text-slate-400">📰</span>
                    </div>
                @endif
                
                <div class="widget-body">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-slate-500">{{ $article->category ?? 'General' }}</span>
                        <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium
                            {{ $article->sentiment === 'Positive' ? 'bg-emerald-100 text-emerald-700' : 
                              ($article->sentiment === 'Negative' ? 'bg-red-100 text-red-700' : 
                              'bg-slate-100 text-slate-700') }}">
                            {{ $article->sentiment ?? 'Neutral' }}
                        </span>
                    </div>
                    
                    <h3 class="font-semibold text-slate-800 line-clamp-2 mb-2">
                        <a href="{{ $article->url ?? '#' }}" target="_blank" class="hover:text-amber-600">
                            {{ $article->title ?? 'News Article' }}
                        </a>
                    </h3>
                    
                    <p class="text-sm text-slate-600 line-clamp-3 mb-4">
                        {{ $article->description ?? 'No description available.' }}
                    </p>
                    
                    <div class="flex items-center justify-between text-xs text-slate-500 pt-4 border-t border-slate-200">
                        <span>{{ $article->source ?? 'Unknown Source' }}</span>
                        <span>{{ $article->published_at ? \Carbon\Carbon::parse($article->published_at)->diffForHumans() : 'Unknown date' }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if(isset($news) && method_exists($news, 'links'))
        <div class="mt-8">
            {{ $news->links() }}
        </div>
    @endif
</div>

@endsection
