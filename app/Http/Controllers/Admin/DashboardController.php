<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use App\Models\Category;

class DashboardController extends Controller
{
        public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_categories' => Category::where('is_active', true)->count(),
            'total_posts' => Post::count(),
            'published_posts' => Post::where('is_published', true)->count(),
            'recent_posts' => Post::with(['category', 'user'])
                ->latest()
                ->take(6)
                ->get(),
            'recent_categories' => Category::withCount(['posts' => function($query) {
                $query->where('is_published', true);
            }])
                ->orderBy('created_at', 'desc')
                ->take(8)
                ->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
