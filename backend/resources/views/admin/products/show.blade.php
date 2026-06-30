@extends('layout.admin')

@section('title', 'Product Details')

@section('content')
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full max-w-md rounded-xl object-cover border border-slate-200 shadow-sm">
                @else
                <div class="w-full max-w-md h-64 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 border border-slate-200 border-dashed">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                @endif
            </div>
            <div class="space-y-5">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">{{ $product->name }}</h2>
                    <p class="text-slate-500 font-mono text-sm mt-1">{{ $product->slug }}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-5 space-y-3 border border-slate-100">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Category</span>
                        <span class="font-semibold text-slate-800">{{ $product->category->name ?? '-' }}</span>
                    </div>
                    <div class="h-px bg-slate-200"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Price</span>
                        <span class="font-semibold text-slate-800">${{ number_format($product->price, 2) }}</span>
                    </div>
                    <div class="h-px bg-slate-200"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Stock</span>
                        <span class="font-semibold text-slate-800">{{ $product->stock }}</span>
                    </div>
                    <div class="h-px bg-slate-200"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Status</span>
                        @if($product->is_active)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Active
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                            Inactive
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @if($product->description)
        <div class="mt-8 pt-6 border-t border-slate-100">
            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3">Description</h3>
            <div class="bg-slate-50 rounded-xl p-5 text-slate-700 text-sm leading-relaxed">
                {{ $product->description }}
            </div>
        </div>
        @endif
    </div>
    <div class="bg-slate-50 px-6 py-4 flex items-center gap-3 border-t border-slate-100">
        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Edit Product
        </a>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Products
        </a>
    </div>
</div>
@endsection
