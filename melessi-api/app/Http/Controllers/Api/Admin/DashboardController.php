<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\BakingClass;
use App\Models\Post;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        return [
            'products' => Product::count(),
            'products_active' => Product::where('is_active', true)->count(),
            'classes_upcoming' => BakingClass::whereDate('class_date', '>=', $today)->where('status', '!=', 'closed')->count(),
            'posts' => Post::count(),
            'upcoming' => BakingClass::whereDate('class_date', '>=', $today)
                ->orderBy('class_date')
                ->orderBy('start_time')
                ->limit(5)
                ->get(['id', 'title', 'class_date', 'start_time', 'end_time', 'price', 'status']),
        ];
    }
}
