<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class BlogController extends Controller
{
        public function index()
    {
        $locale = app()->getLocale();
        $categories = Category::active()
            ->when($locale === 'en', function($query) {
                return $query->hasEnglish();
            }, function($query) {
                return $query->hasTurkish();
            })
            ->withCount(['posts' => function ($query) use ($locale) {
                $query->published();
                if ($locale === 'en') {
                    $query->hasEnglish();
                } else {
                    $query->hasTurkish();
                }
            }])
            ->ordered()
            ->get();

        $query = Post::with(['category', 'user'])->published()->latest();
        if ($locale === 'en') {
            $query->hasEnglish();
        } else {
            $query->hasTurkish();
        }

        $posts = $query->paginate(12);

        return view('blog.index', compact('posts', 'categories'));
    }

        public function show($locale, $slug)
    {
        $post = Post::with(['category', 'user'])
            ->published()
            ->where("slug_{$locale}", $slug)
            ->firstOrFail();
        $post->incrementViewCount();
        $relatedPosts = Post::with(['category'])
            ->published()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->when($locale === 'en', function ($query) {
                return $query->hasEnglish();
            }, function ($query) {
                return $query->hasTurkish();
            })
            ->latest()
            ->take(3)
            ->get();
        $categories = Category::active()
            ->when($locale === 'en', function($query) {
                return $query->hasEnglish();
            }, function($query) {
                return $query->hasTurkish();
            })
            ->withCount(['posts' => function ($query) use ($locale) {
                $query->published();
                if ($locale === 'en') {
                    $query->hasEnglish();
                } else {
                    $query->hasTurkish();
                }
            }])
            ->ordered()
            ->get();

        return view('blog.show', compact('post', 'relatedPosts', 'categories'));
    }

        public function category($locale, $categorySlug)
    {
        $category = Category::active()
            ->when($locale === 'en', function($query) use ($categorySlug) {
                return $query->hasEnglish()->where('slug_en', $categorySlug);
            }, function($query) use ($categorySlug) {
                return $query->hasTurkish()->where('slug_tr', $categorySlug);
            })
            ->firstOrFail();
        $sort = request('sort', 'latest');

        $query = $category->posts()->with(['category', 'user'])->published();
        if ($locale === 'en') {
            $query->hasEnglish();
        } else {
            $query->hasTurkish();
        }
        switch ($sort) {
            case 'oldest':
                $query->orderBy('published_at', 'asc');
                break;
            case 'popular':
                $query->orderBy('view_count', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $posts = $query->paginate(12);
        $otherCategories = Category::active()
            ->where('id', '!=', $category->id)
            ->when($locale === 'en', function($query) {
                return $query->hasEnglish();
            }, function($query) {
                return $query->hasTurkish();
            })
            ->withCount(['posts' => function ($query) use ($locale) {
                $query->published();
                if ($locale === 'en') {
                    $query->hasEnglish();
                } else {
                    $query->hasTurkish();
                }
            }])
            ->ordered()
            ->take(8)
            ->get();
        $categories = Category::active()
            ->when($locale === 'en', function($query) {
                return $query->hasEnglish();
            }, function($query) {
                return $query->hasTurkish();
            })
            ->withCount(['posts' => function ($query) use ($locale) {
                $query->published();
                if ($locale === 'en') {
                    $query->hasEnglish();
                } else {
                    $query->hasTurkish();
                }
            }])
            ->ordered()
            ->get();

        return view('blog.category', compact('category', 'posts', 'otherCategories', 'categories'));
    }
}
