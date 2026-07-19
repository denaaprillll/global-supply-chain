@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-white">Users</h1>
        <p class="text-sm text-slate-400 mt-1">Manage system users.</p>
    </div>
</div>

<div class="rounded-xl border border-slate-800 bg-slate-900 overflow-hidden">
    <table class="w-full text-left text-sm text-slate-400">
        <thead class="bg-slate-950 text-xs uppercase text-slate-300">
            <tr>
                <th scope="col" class="px-6 py-4 font-semibold">Name</th>
                <th scope="col" class="px-6 py-4 font-semibold">Email</th>
                <th scope="col" class="px-6 py-4 font-semibold">Joined At</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse($users as $user)
            <tr class="hover:bg-slate-800/50 transition-colors">
                <td class="px-6 py-4 font-medium text-white">{{ $user->name }}</td>
                <td class="px-6 py-4">{{ $user->email }}</td>
                <td class="px-6 py-4">{{ $user->created_at->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-6 py-8 text-center text-slate-500">No users found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
