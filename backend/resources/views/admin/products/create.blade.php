@extends('layout.admin')

@section('title', 'Create Product')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800">Create New Product</h1>
    <p class="text-sm text-slate-500 mt-1">Add a new product to your store</p>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Product Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition duration-200 @error('name') border-red-400 bg-red-50 @enderror">
                @error('name')
                    <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div>
                <label for="slug" class="block text-sm font-semibold text-slate-700 mb-1.5">Slug <span class="text-slate-400 font-normal">(optional)</span></label>
                <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                    class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm text-slate-800 font-mono focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition duration-200 @error('slug') border-red-400 bg-red-50 @enderror">
                <p class="mt-1 text-xs text-slate-500">Leave empty to auto-generate from name</p>
                @error('slug')
                    <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="price" class="block text-sm font-semibold text-slate-700 mb-1.5">Price ($)</label>
                    <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}" required
                        class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition duration-200 @error('price') border-red-400 bg-red-50 @enderror">
                    @error('price')
                        <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                <div>
                    <label for="stock" class="block text-sm font-semibold text-slate-700 mb-1.5">Stock</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock') }}" required
                        class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition duration-200 @error('stock') border-red-400 bg-red-50 @enderror">
                    @error('stock')
                        <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
            <div>
                <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Category</label>
                <select name="category_id" id="category_id" required
                    class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition duration-200 @error('category_id') border-red-400 bg-red-50 @enderror">
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">Description</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full rounded-lg border-slate-300 border px-4 py-2.5 text-sm text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition duration-200 @error('description') border-red-400 bg-red-50 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div>
                <label for="image" class="block text-sm font-semibold text-slate-700 mb-1.5">Image</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-slate-300 rounded-lg hover:border-indigo-400 hover:bg-indigo-50/50 transition duration-200 cursor-pointer">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-10 w-10 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div class="flex text-sm text-slate-600 justify-center">
                            <label for="image" class="relative cursor-pointer rounded-md font-semibold text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                <span>Choose an image</span>
                                <input id="image" name="image" type="file" class="sr-only" onchange="previewImage(this)">
                            </label>
                        </div>
                        <p class="text-xs text-slate-500">PNG, JPG, GIF up to 5MB</p>
                        <img id="imagePreview" src="#" alt="Preview" class="hidden mx-auto mt-3 max-h-32 max-w-full rounded-lg object-cover border border-slate-200">
                    </div>
                </div>
                @error('image')
                    <p class="mt-1.5 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="flex items-center gap-3 bg-slate-50 rounded-lg p-4 border border-slate-100">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                <label for="is_active" class="text-sm font-medium text-slate-700">Active</label>
            </div>
        </div>
        <div class="mt-8 flex items-center gap-3 pt-6 border-t border-slate-100">
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
