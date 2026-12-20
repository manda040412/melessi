<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Slug;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return Category::withCount('products')->orderBy('sort_order')->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        return response()->json(Category::create([
            'name' => $data['name'],
            'slug' => Slug::unique(Category::class, $data['name']),
            'sort_order' => $data['sort_order'] ?? 0,
        ]), 201);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $category->update([
            'name' => $data['name'],
            'slug' => Slug::unique(Category::class, $data['name'], $category->id),
            'sort_order' => $data['sort_order'] ?? $category->sort_order,
        ]);

        return $category;
    }

    public function destroy(Category $category)
    {
        $category->delete(); // produk di kategori ini otomatis jadi "tanpa kategori"

        return response()->noContent();
    }
}
