@extends('layouts.app')

@section('title', 'Manage Articles')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-white">Articles & Analysis</h1>
        <p class="text-sm text-slate-400 mt-1">Manage manual analysis and insights.</p>
    </div>
</div>

<div class="rounded-xl border border-slate-800 bg-slate-900 overflow-hidden">
    <table class="w-full text-left text-sm text-slate-400">
        <thead class="bg-slate-950 text-xs uppercase text-slate-300">
            <tr>
                <th scope="col" class="px-6 py-4 font-semibold">Title</th>
                <th scope="col" class="px-6 py-4 font-semibold">Author</th>
                <th scope="col" class="px-6 py-4 font-semibold">Published At</th>
                <th scope="col" class="px-6 py-4 font-semibold text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse($articles as $article)
            <tr class="hover:bg-slate-800/50 transition-colors">
                <td class="px-6 py-4 font-medium text-white">{{ $article->title }}</td>
                <td class="px-6 py-4">{{ $article->user ? $article->user->name : 'N/A' }}</td>
                <td class="px-6 py-4">{{ $article->published_at ? $article->published_at->format('M d, Y') : 'Draft' }}</td>
                <td class="px-6 py-4 text-right">
                    <span class="text-emerald-400 cursor-pointer hover:text-emerald-300">Edit</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-slate-500">No articles found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $articles->links() }}
</div>
@endsection
