<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
        public function index()
    {
        $categories = Category::with(['posts' => function($query) {
            $query->where('is_published', true);
        }])
        ->withCount(['posts as published_posts_count' => function($query) {
            $query->where('is_published', true);
        }])
        ->ordered()
        ->paginate(20);

        $pageTitle = 'Kategoriler';
        $pageDescription = 'Blog kategorilerini yönetin';
        $breadcrumbs = [
            ['title' => 'Kategoriler']
        ];

        return view('admin.categories.index', compact('categories', 'pageTitle', 'pageDescription', 'breadcrumbs'));
    }

        public function create()
    {
        $category = new Category();
        $pageTitle = 'Yeni Kategori';
        $pageDescription = 'Yeni blog kategorisi oluşturun';
        $breadcrumbs = [
            ['title' => 'Kategoriler', 'url' => route('admin.categories.index')],
            ['title' => 'Yeni Kategori']
        ];

        return view('admin.categories.create', compact('category', 'pageTitle', 'pageDescription', 'breadcrumbs'));
    }

        public function store(Request $request)
    {
        $validated = $request->validate([
            'name_tr' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'slug_tr' => 'nullable|string|max:255|unique:categories,slug_tr',
            'slug_en' => 'nullable|string|max:255|unique:categories,slug_en',
            'description_tr' => 'nullable|string|max:1000',
            'description_en' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);
        if (empty($validated['slug_tr'])) {
            $validated['slug_tr'] = Str::slug($validated['name_tr']);
        }

        if (!empty($validated['name_en']) && empty($validated['slug_en'])) {
            $validated['slug_en'] = Str::slug($validated['name_en']);
        }
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
            $validated['image'] = $imagePath;
        }
        $validated['sort_order'] = Category::max('sort_order') + 1;
        $validated['is_active'] = $validated['is_active'] ?? false;

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori başarıyla oluşturuldu.');
    }

        public function edit(Category $category)
    {
        $pageTitle = 'Kategori Düzenle';
        $pageDescription = 'Kategori bilgilerini düzenleyin';
        $breadcrumbs = [
            ['title' => 'Kategoriler', 'url' => route('admin.categories.index')],
            ['title' => $category->getName(), 'url' => route('admin.categories.edit', $category)],
            ['title' => 'Düzenle']
        ];

        return view('admin.categories.edit', compact('category', 'pageTitle', 'pageDescription', 'breadcrumbs'));
    }

        public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name_tr' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'slug_tr' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('categories', 'slug_tr')->ignore($category->id)
            ],
            'slug_en' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('categories', 'slug_en')->ignore($category->id)
            ],
            'description_tr' => 'nullable|string|max:1000',
            'description_en' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);
        if (empty($validated['slug_tr'])) {
            $validated['slug_tr'] = Str::slug($validated['name_tr']);
        }

        if (!empty($validated['name_en']) && empty($validated['slug_en'])) {
            $validated['slug_en'] = Str::slug($validated['name_en']);
        }
        if ($request->hasFile('image')) {
            if ($category->image) {
                \Storage::disk('public')->delete($category->image);
            }

            $imagePath = $request->file('image')->store('categories', 'public');
            $validated['image'] = $imagePath;
        }

        $validated['is_active'] = $validated['is_active'] ?? false;

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori başarıyla güncellendi.');
    }

        public function destroy(Category $category)
    {
        if ($category->posts()->count() > 0) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Bu kategoriye bağlı blog yazıları bulunuyor. Önce blog yazılarını silmeniz veya başka kategoriye taşımanız gerekiyor.');
        }
        if ($category->image) {
            \Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori başarıyla silindi.');
    }

        public function toggleStatus(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori durumu güncellendi.',
            'is_active' => $category->is_active
        ]);
    }

        public function updateOrder(Request $request)
    {
        $request->validate([
            'categories' => 'required|array',
            'categories.*' => 'required|integer|exists:categories,id'
        ]);

        foreach ($request->categories as $index => $categoryId) {
            Category::where('id', $categoryId)->update(['sort_order' => $index + 1]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kategori sıralaması güncellendi.'
        ]);
    }
}
