<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
        public function index(Request $request)
    {
        $query = Post::with(['category', 'user'])
            ->withCount(['comments'])
            ->orderBy('created_at', 'desc');
        if ($request->has('status') && $request->status !== '') {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            }
        }
        if ($request->has('category') && $request->category !== '') {
            $query->where('category_id', $request->category);
        }
        if ($request->has('search') && $request->search !== '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title_tr', 'like', "%{$searchTerm}%")
                  ->orWhere('title_en', 'like', "%{$searchTerm}%")
                  ->orWhere('content_tr', 'like', "%{$searchTerm}%")
                  ->orWhere('content_en', 'like', "%{$searchTerm}%");
            });
        }
        $sortBy = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        if (in_array($sortBy, ['created_at', 'published_at', 'view_count', 'title_tr'])) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $posts = $query->paginate(20)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.posts.index', compact('posts', 'categories'));
    }

        public function create()
    {
        $post = new Post();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $users = User::where('role', 'admin')->orderBy('name')->get();

        return view('admin.posts.create', compact('post', 'categories', 'users'));
    }

        public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|string',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ]);
        if (empty($request->title_tr) && empty($request->title_en)) {
            return back()->withErrors(['title' => 'En az bir dilde başlık girilmelidir.'])->withInput();
        }

        if (empty($request->content_tr) && empty($request->content_en)) {
            return back()->withErrors(['content' => 'En az bir dilde içerik girilmelidir.'])->withInput();
        }
        $validated = [];
        $validated['category_id'] = $request->category_id;
        $validated['featured_image'] = $request->featured_image;
        $validated['tags'] = $request->tags;
        $validated['published_at'] = $request->published_at;
        if (!empty($request->title_tr)) {
            $request->validate([
                'title_tr' => 'required|string|max:255',
                'content_tr' => 'required|string',
                'slug_tr' => 'nullable|string|max:255|unique:posts,slug_tr',
                'excerpt_tr' => 'nullable|string|max:500',
                'meta_title_tr' => 'nullable|string|max:255',
                'meta_description_tr' => 'nullable|string|max:500',
            ]);

            $validated['title_tr'] = $request->title_tr;
            $validated['content_tr'] = $request->content_tr;
            $validated['slug_tr'] = $request->slug_tr ?: Str::slug($request->title_tr);
            $validated['excerpt_tr'] = $request->excerpt_tr;
            $validated['meta_title_tr'] = $request->meta_title_tr;
            $validated['meta_description_tr'] = $request->meta_description_tr;
        }
        if (!empty($request->title_en)) {
            $request->validate([
                'title_en' => 'required|string|max:255',
                'content_en' => 'required|string',
                'slug_en' => 'nullable|string|max:255|unique:posts,slug_en',
                'excerpt_en' => 'nullable|string|max:500',
                'meta_title_en' => 'nullable|string|max:255',
                'meta_description_en' => 'nullable|string|max:500',
            ]);

            $validated['title_en'] = $request->title_en;
            $validated['content_en'] = $request->content_en;
            $validated['slug_en'] = $request->slug_en ?: Str::slug($request->title_en);
            $validated['excerpt_en'] = $request->excerpt_en;
            $validated['meta_title_en'] = $request->meta_title_en;
            $validated['meta_description_en'] = $request->meta_description_en;
        }


        $validated['is_published'] = $request->has('is_published') ? 1 : 0;
        $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;
        if ($validated['tags']) {
            $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
        } else {
            $validated['tags'] = null;
        }
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }
        if ($validated['is_published'] && !$validated['published_at']) {
            $validated['published_at'] = now();
        } elseif (!$validated['is_published']) {
            $validated['published_at'] = null;
        }
        $validated['user_id'] = Auth::id();

        $post = Post::create($validated);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Blog yazısı başarıyla oluşturuldu.');
    }

        public function show(Post $post)
    {
        $post->load(['category', 'user']);
        return view('admin.posts.show', compact('post'));
    }

        public function edit(Post $post)
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $users = User::where('role', 'admin')->orderBy('name')->get();

        return view('admin.posts.edit', compact('post', 'categories', 'users'));
    }

        public function update(Request $request, Post $post)
    {

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|string',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ]);
        if (empty($request->title_tr) && empty($request->title_en)) {
            return back()->withErrors(['title' => 'En az bir dilde başlık girilmelidir.'])->withInput();
        }

        if (empty($request->content_tr) && empty($request->content_en)) {
            return back()->withErrors(['content' => 'En az bir dilde içerik girilmelidir.'])->withInput();
        }
        $validated = [];
        $validated['category_id'] = $request->category_id;
        $validated['tags'] = $request->tags;
        $validated['published_at'] = $request->published_at;
        if (!empty($request->title_tr)) {
            $request->validate([
                'title_tr' => 'required|string|max:255',
                'content_tr' => 'required|string',
                'slug_tr' => 'nullable|string|max:255|unique:posts,slug_tr,' . $post->id,
                'excerpt_tr' => 'nullable|string|max:500',
                'meta_title_tr' => 'nullable|string|max:255',
                'meta_description_tr' => 'nullable|string|max:500',
            ]);

            $validated['title_tr'] = $request->title_tr;
            $validated['content_tr'] = $request->content_tr;
            $validated['slug_tr'] = $request->slug_tr ?: Str::slug($request->title_tr);
            $validated['excerpt_tr'] = $request->excerpt_tr;
            $validated['meta_title_tr'] = $request->meta_title_tr;
            $validated['meta_description_tr'] = $request->meta_description_tr;
        } else {
            $validated['title_tr'] = null;
            $validated['content_tr'] = null;
            $validated['slug_tr'] = null;
            $validated['excerpt_tr'] = null;
            $validated['meta_title_tr'] = null;
            $validated['meta_description_tr'] = null;
        }
        if (!empty($request->title_en)) {
            $request->validate([
                'title_en' => 'required|string|max:255',
                'content_en' => 'required|string',
                'slug_en' => 'nullable|string|max:255|unique:posts,slug_en,' . $post->id,
                'excerpt_en' => 'nullable|string|max:500',
                'meta_title_en' => 'nullable|string|max:255',
                'meta_description_en' => 'nullable|string|max:500',
            ]);

            $validated['title_en'] = $request->title_en;
            $validated['content_en'] = $request->content_en;
            $validated['slug_en'] = $request->slug_en ?: Str::slug($request->title_en);
            $validated['excerpt_en'] = $request->excerpt_en;
            $validated['meta_title_en'] = $request->meta_title_en;
            $validated['meta_description_en'] = $request->meta_description_en;
        } else {
            $validated['title_en'] = null;
            $validated['content_en'] = null;
            $validated['slug_en'] = null;
            $validated['excerpt_en'] = null;
            $validated['meta_title_en'] = null;
            $validated['meta_description_en'] = null;
        }


        $validated['is_published'] = $request->has('is_published') ? 1 : 0;
        $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $validated['slug_tr'] = $validated['slug_tr'] ?: Str::slug($validated['title_tr']);
        if ($validated['title_en']) {
            $validated['slug_en'] = $validated['slug_en'] ?: Str::slug($validated['title_en']);
        }
        if ($validated['tags']) {
            $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
        } else {
            $validated['tags'] = null;
        }
        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }
        if ($validated['is_published'] && !$post->published_at && !$validated['published_at']) {
            $validated['published_at'] = now();
        } elseif (!$validated['is_published']) {
            $validated['published_at'] = null;
        }

        $post->update($validated);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Blog yazısı başarıyla güncellendi.');
    }

        public function destroy(Post $post)
    {
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Blog yazısı başarıyla silindi.');
    }

        public function toggleStatus(Post $post)
    {
        $post->update([
            'is_published' => !$post->is_published,
            'published_at' => !$post->is_published ? now() : null,
        ]);

        return response()->json([
            'success' => true,
            'is_published' => $post->is_published,
            'message' => $post->is_published ? 'Yazı yayınlandı.' : 'Yazı taslak olarak kaydedildi.',
        ]);
    }

        public function toggleFeatured(Post $post)
    {
        $post->update([
            'is_featured' => !$post->is_featured,
        ]);

        return response()->json([
            'success' => true,
            'is_featured' => $post->is_featured,
            'message' => $post->is_featured ? 'Yazı öne çıkarıldı.' : 'Yazı öne çıkarma listesinden çıkarıldı.',
        ]);
    }

        public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:publish,unpublish,feature,unfeature,delete',
            'posts' => 'required|array',
            'posts.*' => 'exists:posts,id',
        ]);

        $posts = Post::whereIn('id', $request->posts);

        switch ($request->action) {
            case 'publish':
                $posts->update([
                    'is_published' => true,
                    'published_at' => now(),
                ]);
                $message = 'Seçilen yazılar yayınlandı.';
                break;

            case 'unpublish':
                $posts->update([
                    'is_published' => false,
                    'published_at' => null,
                ]);
                $message = 'Seçilen yazılar taslak olarak kaydedildi.';
                break;

            case 'feature':
                $posts->update(['is_featured' => true]);
                $message = 'Seçilen yazılar öne çıkarıldı.';
                break;

            case 'unfeature':
                $posts->update(['is_featured' => false]);
                $message = 'Seçilen yazılar öne çıkarma listesinden çıkarıldı.';
                break;

            case 'delete':
                $postsToDelete = $posts->get();
                foreach ($postsToDelete as $post) {
                    if ($post->featured_image) {
                        Storage::disk('public')->delete($post->featured_image);
                    }
                }
                $posts->delete();
                $message = 'Seçilen yazılar silindi.';
                break;
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', $message);
    }

        public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        try {
            $file = $request->file('file');
            $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
            if (!in_array($file->getMimeType(), $allowedMimes)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Geçersiz dosya türü.'
                ], 400);
            }
            if ($file->getSize() > 5 * 1024 * 1024) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dosya boyutu çok büyük (max 5MB).'
                ], 400);
            }
            $fileName = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $directory = 'uploads/posts/' . date('Y/m');
            $path = $file->storeAs($directory, $fileName, 'public');
            return response()->json([
                'success' => true,
                'url' => Storage::url($path),
                'message' => 'Resim başarıyla yüklendi.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Summernote resim upload hatası', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Resim yükleme sırasında bir hata oluştu.'
            ], 500);
        }
    }
}
