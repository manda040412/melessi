<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Media;
use App\Support\Slug;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'category_id' => 'nullable|exists:categories,id',
            'size' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:3000',
            'sort_order' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    public function index()
    {
        return Product::with('category:id,name,slug')->orderBy('sort_order')->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $v = $request->validate($this->rules());

        $product = Product::create([
            'category_id' => $v['category_id'] ?? null,
            'name' => $v['name'],
            'slug' => Slug::unique(Product::class, trim($v['name'] . ' ' . ($v['size'] ?? ''))),
            'size' => $v['size'] ?? null,
            'description' => $v['description'] ?? null,
            'sort_order' => $v['sort_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'image_path' => $request->hasFile('image') ? Media::store($request->file('image'), 'products') : null,
        ]);

        return response()->json($product->load('category:id,name,slug'), 201);
    }

    public function update(Request $request, Product $product)
    {
        $v = $request->validate($this->rules());

        $data = [
            'category_id' => $v['category_id'] ?? null,
            'name' => $v['name'],
            'size' => $v['size'] ?? null,
            'description' => $v['description'] ?? null,
            'sort_order' => $v['sort_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($product->name !== $v['name'] || $product->size !== ($v['size'] ?? null)) {
            $data['slug'] = Slug::unique(Product::class, trim($v['name'] . ' ' . ($v['size'] ?? '')), $product->id);
        }

        if ($request->hasFile('image')) {
            Media::delete($product->image_path);
            $data['image_path'] = Media::store($request->file('image'), 'products');
        } elseif ($request->boolean('remove_image')) {
            Media::delete($product->image_path);
            $data['image_path'] = null;
        }

        $product->update($data);

        return $product->load('category:id,name,slug');
    }

    public function destroy(Product $product)
    {
        Media::delete($product->image_path);
        $product->delete();

        return response()->noContent();
    }
}
