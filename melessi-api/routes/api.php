<?php

use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\ClassController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\PostController;
use App\Http\Controllers\Api\Admin\ProductController;
use App\Http\Controllers\Api\Admin\ProfileController;
use App\Http\Controllers\Api\Admin\SettingController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PublicController;
use Illuminate\Support\Facades\Route;

/* ---------- Publik (website customer) ---------- */
Route::get('/settings', [PublicController::class, 'settings']);
Route::get('/categories', [PublicController::class, 'categories']);
Route::get('/products', [PublicController::class, 'products']);
Route::get('/products/{slug}', [PublicController::class, 'product']);
Route::get('/classes', [PublicController::class, 'classes']);
Route::get('/posts', [PublicController::class, 'posts']);
Route::get('/posts/{slug}', [PublicController::class, 'post']);

/* ---------- Auth admin ---------- */
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

/* ---------- Admin (wajib login / token) ---------- */
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::prefix('admin')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);

        Route::apiResource('categories', CategoryController::class)->except(['show']);
        Route::apiResource('products', ProductController::class)->except(['show']);
        Route::apiResource('classes', ClassController::class)->except(['show']);
        Route::apiResource('posts', PostController::class)->except(['show']);

        Route::get('settings', [SettingController::class, 'index']);
        Route::put('settings', [SettingController::class, 'update']);
        Route::post('settings/image', [SettingController::class, 'uploadImage']);
        Route::delete('settings/image/{key}', [SettingController::class, 'deleteImage']);

        Route::put('profile', [ProfileController::class, 'update']);
    });
});
