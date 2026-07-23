@extends('layouts.admin')

@section('title', 'Article Analysis')

@push('styles')
<style>
/* Article Analysis specific styles following DaisyRisk design system */
.art-analysis-stat {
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
.art-analysis-stat:hover {
    box-shadow: 0 4px 20px rgba(212,160,23,0.14);
    transform: translateY(-2px);
}
.art-analysis-table {
    background: #fff;
    border: 1px solid #EDE5C8;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(212,160,23,0.05);
}
.art-sentiment-positive {
    background: #DCFCE7;
    color: #166534;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}
.art-sentiment-negative {
    background: #FEE2E2;
    color: #991B1B;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}
.art-sentiment-neutral {
    background: #FFFBEB;
    color: #92400E;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}
.art-analyze-btn {
    background: linear-gradient(135deg, #F59E0B, #D97706);
    color: white;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
}
.art-analyze-btn:hover {
    background: linear-gradient(135deg, #D97706, #B45309);
    box-shadow: 0 3px 12px rgba(245,158,11,0.3);
    transform: translateY(-1px);
}
</style>
@endpush

@section('content')

{{-- Page Header --}}
<div class="mb-7 flex items-center justify-between flex-wrap gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-800 leading-tight">
            Article <span style="color:#F59E0B;">Analysis</span>
        </h1>
        <p class="text-sm text-slate-500 mt-1">Kelola artikel dan analisis sentimen untuk Risk Scoring Engine</p>
    </div>
    <div class="flex items-center gap-3">
        <form method="POST" action="{{ route('admin.articles.analyze-all') }}" class="inline">
            @csrf
            <button type="submit" 
                    class="art-analyze-btn inline-flex items-center gap-2 px-4 py-2"
                    onclick="return confirm('Apakah Anda yakin ingin menganalisis semua artikel yang belum dianalisis?')">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Analyze All
            </button>
        </form>
    </div>
</div>

{{-- Summary Statistics --}}
<div class="adm-stat-grid mb-8">
    <div class="art-analysis-stat">
        <div class="adm-stat-icon adm-stat-icon-blue">📰</div>
        <div>
            <div class="adm-stat-num">{{ number_format($totalArticles) }}</div>
            <div class="adm-stat-label">Total Articles</div>
            <span class="adm-stat-badge adm-stat-badge-blue">All sources</span>
        </div>
    </div>
    
    <div class="art-analysis-stat">
        <div class="adm-stat-icon adm-stat-icon-green">✅</div>
        <div>
            <div class="adm-stat-num">{{ number_format($analyzedArticles) }}</div>
            <div class="adm-stat-label">Analyzed Articles</div>
            <span class="adm-stat-badge adm-stat-badge-green">Completed</span>
        </div>
    </div>
    
    <div class="art-analysis-stat">
        <div class="adm-stat-icon adm-stat-icon-amber">📌</div>
        <div>
            <div class="adm-stat-num">{{ number_format($publishedArticles) }}</div>
            <div class="adm-stat-label">Published Articles</div>
            <span class="adm-stat-badge adm-stat-badge-amber">Live</span>
        </div>
    </div>
    
    <div class="art-analysis-stat">
        <div class="adm-stat-icon adm-stat-icon-violet">⏳</div>
        <div>
            <div class="adm-stat-num">{{ number_format($pendingAnalysis) }}</div>
            <div class="adm-stat-label">Pending Analysis</div>
            <span class="adm-stat-badge adm-stat-badge-violet">Queue</span>
        </div>
    </div>
</div>
{{-- Articles Table --}}
<div class="art-analysis-table">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead style="background:linear-gradient(135deg, rgba(254,243,199,0.4), #fff);border-bottom:1px solid #EDE5C8;">
                <tr class="text-xs uppercase text-slate-600 font-semibold">
                    <th class="px-6 py-4">Thumbnail</th>
                    <th class="px-6 py-4">Title</th>
                    <th class="px-6 py-4">Country</th>
                    <th class="px-6 py-4">Category</th>
                    <th class="px-6 py-4">Published Date</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Sentiment</th>
                    <th class="px-6 py-4">Risk Impact</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>
            <tbody style="divide-y:1px solid #F9F5EC;">
                @forelse($news as $article)
                <tr class="hover:bg-gray-50 transition-colors border-b border-gray-100">
                    <td class="px-6 py-4">
                        @if($article->image_url)
                            <img src="{{ $article->image_url }}" 
                                 alt="Article thumbnail" 
                                 class="w-12 h-8 rounded object-cover border border-gray-200">
                        @else
                            <div class="w-12 h-8 bg-gray-100 border border-gray-200 rounded flex items-center justify-center">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-slate-800 max-w-xs truncate">{{ $article->title }}</div>
                        <div class="text-xs text-slate-500 mt-1">{{ Str::limit($article->description, 60) }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($article->country)
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                {{ $article->country->name }}
                            </span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                                Global
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $article->newsCategory?->name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-slate-600 text-sm">
                        {{ $article->published_at ? $article->published_at->format('M d, Y') : '-' }}
                    </td>
                    <td class="px-6 py-4">
                        @if($article->newsSentiment)
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                Analyzed
                            </span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                                Not Analyzed
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($article->newsSentiment)
                            @php $sentiment = $article->newsSentiment->sentiment; @endphp
                            @if($sentiment === 'positive')
                                <span class="art-sentiment-positive">Positive</span>
                            @elseif($sentiment === 'negative')
                                <span class="art-sentiment-negative">Negative</span>
                            @else
                                <span class="art-sentiment-neutral">Neutral</span>
                            @endif
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($article->newsSentiment)
                            @php
                                $impact = 0;
                                if ($article->newsSentiment->sentiment === 'positive') {
                                    $impact = round($article->newsSentiment->positive_score * 10);
                                } elseif ($article->newsSentiment->sentiment === 'negative') {
                                    $impact = -round($article->newsSentiment->negative_score * 10);
                                }
                            @endphp
                            @if($impact > 0)
                                <span class="text-green-600 font-bold">+{{ $impact }}</span>
                            @elseif($impact < 0)
                                <span class="text-red-600 font-bold">{{ $impact }}</span>
                            @else
                                <span class="text-gray-500 font-medium">0</span>
                            @endif
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.articles.show', $article) }}" 
                               class="text-blue-600 hover:text-blue-800 p-1 rounded transition-colors"
                               title="View Details">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                            
                            @if(!$article->newsSentiment)
                                <form method="POST" action="{{ route('admin.articles.analyze', $article) }}" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="text-orange-600 hover:text-orange-800 p-1 rounded transition-colors"
                                            title="Analyze Sentiment">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                            
                            <form method="POST" action="{{ route('admin.articles.toggle-publish', $article) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="text-purple-600 hover:text-purple-800 p-1 rounded transition-colors"
                                        title="{{ $article->published_at ? 'Set to Draft' : 'Publish' }}">
                                    @if($article->published_at)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    @endif
                                </button>
                            </form>
                            
                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:text-red-800 p-1 rounded transition-colors"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')"
                                        title="Delete Article">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-12 text-center">
                        <div class="text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                            </svg>
                            <p class="text-lg font-medium mb-2 text-gray-600">Tidak ada artikel ditemukan</p>
                            <p class="text-sm text-gray-500">Artikel dari News API akan muncul di sini</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if($news->hasPages())
<div class="mt-6">
    {{ $news->links() }}
</div>
@endif

@endsection