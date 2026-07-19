@extends('layouts.public')

@section('title', 'News Intelligence')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight text-white">News Intelligence</h1>
        <p class="mt-2 text-sm text-slate-400">Global logistics, trade, and economy news with Lexicon-based Sentiment Analysis.</p>
    </div>

    <!-- Sentiment Stats -->
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="rounded-xl bg-slate-800 p-6 border border-emerald-500/20 text-center shadow-lg shadow-black/20">
            <p class="text-3xl font-bold text-emerald-400">{{ $stats['positive_pct'] }}%</p>
            <p class="text-sm font-medium text-slate-400 mt-1">Positive News</p>
        </div>
        <div class="rounded-xl bg-slate-800 p-6 border border-slate-700 text-center shadow-lg shadow-black/20">
            <p class="text-3xl font-bold text-slate-300">{{ $stats['neutral_pct'] }}%</p>
            <p class="text-sm font-medium text-slate-400 mt-1">Neutral News</p>
        </div>
        <div class="rounded-xl bg-slate-800 p-6 border border-red-500/20 text-center shadow-lg shadow-black/20">
            <p class="text-3xl font-bold text-red-400">{{ $stats['negative_pct'] }}%</p>
            <p class="text-sm font-medium text-slate-400 mt-1">Negative News</p>
        </div>
    </div>

    <!-- News List -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 md:grid-cols-2">
        @foreach($news as $article)
            <div class="flex flex-col rounded-xl bg-slate-800 border border-slate-700 overflow-hidden shadow-lg shadow-black/20">
                @if($article->image_url)
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="h-48 w-full object-cover">
                @else
                    <div class="h-48 w-full bg-slate-900 flex items-center justify-center">
                        <span class="text-slate-600">No Image</span>
                    </div>
                @endif
                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-slate-400">{{ $article->category }}</span>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium border
                            {{ $article->sentiment === 'Positive' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 
                              ($article->sentiment === 'Negative' ? 'bg-red-500/10 text-red-400 border-red-500/20' : 
                              'bg-slate-500/10 text-slate-300 border-slate-500/20') }}">
                            {{ $article->sentiment }}
                        </span>
                    </div>
                    <h3 class="text-lg font-medium text-white line-clamp-2 mb-2" title="{{ $article->title }}">
                        <a href="{{ $article->url }}" target="_blank" class="hover:text-emerald-400">{{ $article->title }}</a>
                    </h3>
                    <p class="text-sm text-slate-400 line-clamp-3 mb-4 flex-1">
                        {{ $article->description }}
                    </p>
                    <div class="flex items-center justify-between text-xs text-slate-500 pt-4 border-t border-slate-700">
                        <span>{{ $article->source }}</span>
                        <span>{{ \Carbon\Carbon::parse($article->published_at)->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $news->links() }}
    </div>
@endsection
