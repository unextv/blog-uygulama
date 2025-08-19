<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController;


Route::get('/', [BlogController::class, 'index'])->name('home');

// Authentication Routes -
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin Routes -
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kategoriler -
    Route::resource('categories', CategoryController::class);
    Route::post('/categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
    Route::post('/categories/update-order', [CategoryController::class, 'updateOrder'])->name('categories.update-order');

    // Blog Yazıları -
    Route::resource('posts', PostController::class);
    Route::post('/posts/{post}/toggle-status', [PostController::class, 'toggleStatus'])->name('posts.toggle-status');
    Route::post('/posts/{post}/toggle-featured', [PostController::class, 'toggleFeatured'])->name('posts.toggle-featured');
    Route::post('/posts/bulk-action', [PostController::class, 'bulkAction'])->name('posts.bulk-action');

    //   - Summernote resim upload endpoint'i
    Route::post('/upload-image', [PostController::class, 'uploadImage'])->name('upload-image');
});

// Dil prefix'li route'lar
Route::prefix('{locale}')->where(['locale' => 'tr|en'])->group(function () {

    // Blog anasayfa
    Route::get('/', [BlogController::class, 'index'])->name('blog.index');

    // Blog post detay
    Route::get('/post/{slug}', [BlogController::class, 'show'])->name('blog.show');

    // Kategori sayfası
    Route::get('/category/{categorySlug}', [BlogController::class, 'category'])->name('blog.category');

});
