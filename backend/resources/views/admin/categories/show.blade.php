@extends('layout.admin')

@section('title', 'Category Details')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Category Details</h1>
    <p class="text-sm text-gray-500 mt-1">Viewing category information</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">{{ $category->name }}</h2>
                <p class="text-sm text-gray-500 font-mono mt-1">{{ $category->slug }}</p>
            </div>
            <div>
                @if($category->is_active)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                    Active
                </span>
                @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                    Inactive
                </span>
                @endif
            </div>
        </div>

        <div class="border-t border-gray-100 pt-6">
            <h3 class="text-sm font-medium text-gray-500 uppercase mb-3">Description</h3>
            <div class="bg-gray-50 rounded-lg p-4 text-gray-700 text-sm">
                {{ $category->description ?? 'No description provided.' }}
            </div>
        </div>

        <div class="border-t border-gray-100 pt-6">
            <h3 class="text-sm font-medium text-gray-500 uppercase mb-3">Timestamps</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-500">Created:</span>
                    <span class="ml-2 text-gray-800">{{ $category->created_at?->format('M d, Y H:i') ?? 'N/A' }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Updated:</span>
                    <span class="ml-2 text-gray-800">{{ $category->updated_at?->format('M d, Y H:i') ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-gray-50 px-6 py-4 flex items-center gap-3">
        <a href="{{ route('admin.categories.edit', $category->id) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
            Edit
        </a>
        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">
            Back to List
        </a>
    </div>
</div>
@endsection
