@extends('layout.admin')

@section('title', 'Product Details')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                @if($product->image)
                <img src="{{ filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full max-w-md rounded-lg object-cover border border-gray-200">
                @else
                <div class="w-full max-w-md h-64 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 border border-gray-200">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                @endif
            </div>
            <div class="space-y-4">
                <h2 class="text-2xl font-bold text-gray-800">{{ $product->name }}</h2>
                <p class="text-gray-500 font-mono">{{ $product->slug }}</p>
                <div class="bg-gray-50 rounded-lg p-4 space-y-2">
                    <div class="flex justify-between"><span class="text-gray-500">Category</span><span class="font-medium">{{ $product->category->name ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Price</span><span class="font-medium">${{ number_format($product->price, 2) }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Stock</span><span class="font-medium">{{ $product->stock }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Status</span>
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        @if($product->description)
        <div class="mt-6 border-t border-gray-100 pt-6">
            <h3 class="text-sm font-medium text-gray-500 uppercase mb-2">Description</h3>
            <p class="text-gray-700">{{ $product->description }}</p>
        </div>
        @endif
    </div>
    <div class="bg-gray-50 px-6 py-4 flex items-center gap-3">
        <a href="{{ route('admin.products.edit', $product->id) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">Edit</a>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">Back</a>
    </div>
</div>
@endsection
