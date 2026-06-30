<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    protected function isAdminRequest(): bool
    {
        return str_starts_with(request()->path(), 'api/admin/');
    }

    private function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        do {
            $query = Product::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            if (! $query->exists()) {
                return $slug;
            }
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        } while (true);
    }

    protected function formatProduct($product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'price' => $product->price,
            'stock' => $product->stock,
            'category_id' => $product->category_id,
            'is_active' => $product->is_active,
            'image' => $product->image,
            'image_url' => $product->image_url,
            'category' => $product->category ? ['id' => $product->category->id, 'name' => $product->category->name] : null,
            'primary_image' => $product->primaryImage ? ['image_url' => $product->primaryImage->image_url] : null,
            'images' => $product->images->map(fn($img) => ['image_url' => $img->image_url])
        ];
    }

    public function index(Request $request)
    {
        $query = $this->isAdminRequest() ? Product::query() : Product::where('is_active', true);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($sort = $request->input('sort')) {
            match ($sort) {
                'price_asc' => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'newest' => $query->orderBy('created_at', 'desc'),
                'name_asc' => $query->orderBy('name', 'asc'),
                default => $query->orderBy('created_at', 'desc'),
            };
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->with(['category:id,name', 'primaryImage', 'images'])->get();

        return response()->json($products->map(fn($p) => $this->formatProduct($p)), 200);
    }

    public function show(string $id)
    {
        $query = $this->isAdminRequest() ? Product::query() : Product::where('is_active', true);
        $product = $query->with(['category:id,name', 'primaryImage', 'images'])->findOrFail($id);

        return response()->json($this->formatProduct($product), 200);
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $products = Product::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            })
            ->with(['category:id,name', 'primaryImage', 'images'])
            ->get();

        return response()->json($products->map(fn($p) => $this->formatProduct($p)), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $validated['slug'] = $validated['slug'] ?: $this->generateUniqueSlug($validated['name']);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($validated);

        return response()->json($this->formatProduct($product->load(['category:id,name', 'primaryImage', 'images'])), 201);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,'.$product->id.',id',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $validated['slug'] = $validated['slug'] ?? $this->generateUniqueSlug($validated['name'] ?? $product->name, $product->id);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return response()->json($this->formatProduct($product->load(['category:id,name', 'primaryImage', 'images'])));
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(null, 204);
    }
}