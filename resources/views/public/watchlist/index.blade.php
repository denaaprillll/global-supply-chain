@extends('layouts.public')

@section('title', 'My Watchlist')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight text-white">My Watchlist</h1>
        <p class="mt-2 text-sm text-slate-400">Your favorite countries being monitored for supply chain risks.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-lg bg-emerald-500/20 border border-emerald-500/40 px-4 py-3 text-emerald-300 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($watchlists->count() > 0)
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($watchlists as $watchlist)
                @php $country = $watchlist->country; @endphp
                <div class="relative flex flex-col rounded-xl bg-slate-800 p-6 border border-slate-700 hover:border-emerald-500 transition-colors shadow-lg shadow-black/20">
                    <div class="flex items-center justify-between mb-4 border-b border-slate-700 pb-2">
                        <h3 class="text-lg font-medium text-white">{{ $country->name }}</h3>
                        <form method="POST" action="{{ route('public.watchlist.toggle', $country->id) }}">
                            @csrf
                            <button type="submit" class="text-red-400 hover:text-red-300 text-xs font-medium">Remove</button>
                        </form>
                    </div>
                    
                    @php
                        $risk = $country->riskScores()->latest('calculated_at')->first();
                        $weather = $country->weatherRecords()->latest('recorded_at')->first();
                    @endphp
                    
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Risk Score:</span>
                            <span class="font-bold {{ $risk && $risk->total_score > 60 ? 'text-red-400' : ($risk && $risk->total_score > 30 ? 'text-amber-400' : 'text-emerald-400') }}">
                                {{ $risk ? $risk->total_score : 'N/A' }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Weather Alert:</span>
                            <span class="text-white">{{ $weather && $weather->storm_risk > 50 ? 'High Storm Risk' : 'Normal' }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-t border-slate-700 flex justify-between text-xs text-emerald-500 font-medium">
                        <a href="{{ route('public.countries.show', $country->iso2) }}">View Full Details &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-xl bg-slate-800 p-12 border border-slate-700 text-center shadow-lg shadow-black/20">
            <p class="text-slate-400 mb-4">You don't have any countries in your watchlist yet.</p>
            <a href="{{ route('public.dashboard') }}" class="inline-flex items-center bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-md font-medium transition-colors">
                Browse Countries
            </a>
        </div>
    @endif
@endsection
