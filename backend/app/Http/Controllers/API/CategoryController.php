<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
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
            $query = Category::where('slug', $slug);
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

    public function index()
    {
        $categories = Category::latest()->get(['id', 'name', 'slug', 'description', 'is_active']);

        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = $validated['slug'] ?: $this->generateUniqueSlug($validated['name']);

        $validated['is_active'] = $request->boolean('is_active');

        $category = Category::create($validated);

        return response()->json($category, 201);
    }

    public function show(string $id)
    {
        $category = Category::findOrFail($id);

        return response()->json($category);
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug,'.$category->id.',id',
            'description' => 'nullable|string',
        ]);

        $validated['slug'] = $validated['slug'] ?: $this->generateUniqueSlug($validated['name'], $category->id);

        $validated['is_active'] = $request->boolean('is_active');

        $category->update($validated);

        return response()->json($category);
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(null, 204);
    }
}
