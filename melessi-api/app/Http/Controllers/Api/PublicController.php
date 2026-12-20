<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BakingClass;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

/** Endpoint publik (dipakai website customer, tanpa login). */
class PublicController extends Controller
{
    public function settings()
    {
        return Setting::payload();
    }

    public function categories()
    {
        return Category::orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'slug']);
    }

    public function products()
    {
        return Product::with('category:id,name,slug')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function product(string $slug)
    {
        return Product::with('category:id,name,slug')
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();
    }

    /** Kelas yang belum lewat dan tidak disembunyikan (status closed). */
    public function classes()
    {
        return BakingClass::where('status', '!=', 'closed')
            ->whereDate('class_date', '>=', now()->toDateString())
            ->orderBy('class_date')
            ->orderBy('start_time')
            ->get();
    }

    public function posts(Request $request)
    {
        return Post::where('is_published', true)
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();
    }

    public function post(string $slug)
    {
        return Post::where('is_published', true)->where('slug', $slug)->firstOrFail();
    }
}
