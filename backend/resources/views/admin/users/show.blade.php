@extends('layout.admin')

@section('title', 'User Details')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800">User Details</h1>
    <p class="text-sm text-slate-500 mt-1">Viewing user information</p>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="p-6">
        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-slate-100">
            <div class="w-14 h-14 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-full flex items-center justify-center text-white text-xl font-bold shadow-sm">
                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
            </div>
            <div>
                <h2 class="text-xl font-semibold text-slate-800">{{ $user->name }}</h2>
                <p class="text-sm text-slate-500">{{ $user->email }}</p>
            </div>
        </div>
        <div class="space-y-4">
            <div class="flex justify-between items-center py-2">
                <span class="text-sm text-slate-500 font-medium">Role</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
            <div class="h-px bg-slate-100"></div>
            <div class="flex justify-between items-center py-2">
                <span class="text-sm text-slate-500 font-medium">Joined</span>
                <span class="text-sm font-medium text-slate-800">{{ $user->created_at?->format('M d, Y H:i') ?? 'N/A' }}</span>
            </div>
            <div class="h-px bg-slate-100"></div>
            <div class="flex justify-between items-center py-2">
                <span class="text-sm text-slate-500 font-medium">Orders</span>
                <span class="text-sm font-bold text-slate-800">{{ $user->orders_count ?? $user->orders()->count() }}</span>
            </div>
        </div>
    </div>
    <div class="bg-slate-50 px-6 py-4 flex items-center gap-3 border-t border-slate-100">
        <a href="{{ route('admin.users.index') }}" class="btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Users
        </a>
    </div>
</div>
@endsection
