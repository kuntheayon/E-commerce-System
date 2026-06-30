@extends('layout.admin')

@section('title', 'Category Details')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800">Category Details</h1>
    <p class="text-sm text-slate-500 mt-1">Viewing category information</p>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-800">{{ $category->name }}</h2>
                <p class="text-sm text-slate-500 font-mono mt-1">{{ $category->slug }}</p>
            </div>
            <div>
                @if($category->is_active)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Active
                </span>
                @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    Inactive
                </span>
                @endif
            </div>
        </div>

        <div class="border-t border-slate-100 pt-6">
            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3">Description</h3>
            <div class="bg-slate-50 rounded-xl p-5 text-slate-700 text-sm leading-relaxed border border-slate-100">
                {{ $category->description ?? 'No description provided.' }}
            </div>
        </div>

        <div class="border-t border-slate-100 pt-6">
            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3">Timestamps</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-slate-500 text-xs uppercase tracking-wider">Created</span>
                    <p class="text-slate-800 font-medium mt-0.5">{{ $category->created_at?->format('M d, Y H:i') ?? 'N/A' }}</p>
                </div>
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-100">
                    <span class="text-slate-500 text-xs uppercase tracking-wider">Updated</span>
                    <p class="text-slate-800 font-medium mt-0.5">{{ $category->updated_at?->format('M d, Y H:i') ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-slate-50 px-6 py-4 flex items-center gap-3 border-t border-slate-100">
        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Edit Category
        </a>
        <a href="{{ route('admin.categories.index') }}" class="btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to List
        </a>
    </div>
</div>
@endsection
