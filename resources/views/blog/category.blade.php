@extends('layouts.app')

@section('title', $category->getName() . ' - ' . e(config('app.name', 'Blog')))
@section('meta_description', $category->getDescription() ?: (is_english() ? 'Articles in ' . $category->getName() . ' category' : $category->getName() . ' kategorisindeki makaleler'))
@section('og_title', $category->getName() . ' - ' . e(config('app.name', 'Blog')))
@section('og_description', $category->getDescription() ?: (is_english() ? 'Articles in ' . $category->getName() . ' category' : $category->getName() . ' kategorisindeki makaleler'))
@section('canonical', url()->current())
@php
    // Build hreflang alternates for category if available in each language
    $alternates = [];
    if (!empty($category->slug_tr) && !empty($category->name_tr)) {
        $alternates['tr'] = route('blog.category', ['locale' => 'tr', 'categorySlug' => $category->slug_tr]);
    }
    if (!empty($category->slug_en) && !empty($category->name_en)) {
        $alternates['en'] = route('blog.category', ['locale' => 'en', 'categorySlug' => $category->slug_en]);
    }
@endphp

@section('page-header')
    <div class="text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
            {{ $category->getName() }}
        </h1>
        @if($category->getDescription())
            <p class="text-lg text-gray-600 max-w-3xl mx-auto mb-6 leading-relaxed">
                {{ $category->getDescription() }}
            </p>
        @endif
        <div class="inline-flex items-center bg-gray-100 border border-gray-300 rounded-lg px-4 py-2 text-gray-700">
            <i class="fas fa-file-alt mr-2"></i>
            {{ $posts->total() }} {{ is_english() ? 'articles' : 'makale' }}
        </div>
    </div>
@endsection

@section('content')


    <!-- Posts Grid -->
    @if($posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
                <article class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-200 group">
                    @if($post->featured_image)
                        <div class="aspect-video bg-gray-200 overflow-hidden">
                            <img src="{{ get_image($post->featured_image) }}"
                                 alt="{{ $post->getTitle() }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                        </div>
                    @endif

                    <div class="p-5">
                        <!-- Featured Badge -->
                        @if($post->is_featured)
                            <div class="mb-4">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium bg-black text-white">
                                    <i class="fas fa-star mr-2"></i>
                                    {{ is_english() ? 'Featured' : 'Öne Çıkan' }}
                                </span>
                            </div>
                        @endif

                        <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-black transition-colors duration-200">
                            <a href="{{ route('blog.show', [app()->getLocale(), $post->getSlug()]) }}">
                                {{ $post->getTitle() }}
                            </a>
                        </h3>

                        @if($post->getExcerpt())
                            <p class="text-gray-600 mb-4 line-clamp-3 text-sm leading-relaxed">
                                {{ truncateText($post->getExcerpt(), 120) }}
                            </p>
                        @endif

                        <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-2"></i>
                                <time datetime="{{ $post->published_at->toISOString() }}">
                                    {{ date_tr($post->published_at, 'd M Y') }}
                                </time>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-eye mr-1"></i>
                                <span>{{ $post->view_count }}</span>
                            </div>
                        </div>

                        <a href="{{ route('blog.show', [app()->getLocale(), $post->getSlug()]) }}"
                           class="inline-flex items-center justify-center w-full px-4 py-2.5 rounded-lg bg-black text-white font-medium hover:bg-gray-800 transition-colors duration-200 text-sm">
                            {{ __('general.read_more') ?? 'Read More' }}
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
            <div class="mt-12 flex justify-center">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 px-6 py-4">
                    {{ $posts->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <div class="max-w-lg mx-auto">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-file-alt text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">
                    {{ is_english() ? 'No articles found' : 'Bu kategoride makale bulunamadı' }}
                </h3>
                <p class="text-gray-600 mb-8 text-base leading-relaxed">
                    {{ is_english() ? 'There are no articles in this category yet. Check back later or browse other categories.' : 'Bu kategoride henüz makale bulunmuyor. Daha sonra tekrar kontrol edin veya diğer kategorilere göz atın.' }}
                </p>
                <a href="{{ route('blog.index', app()->getLocale()) }}"
                   class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-black text-white font-medium hover:bg-gray-800 transition-colors duration-200">
                    <i class="fas fa-home mr-2"></i>
                    {{ is_english() ? 'Browse All Articles' : 'Tüm Makalelere Göz At' }}
                </a>
            </div>
        </div>
    @endif

    <!-- Other Categories -->
    @if(isset($otherCategories) && $otherCategories->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mt-8">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-tags mr-2 text-gray-600"></i>
                    {{ is_english() ? 'Explore Other Categories' : 'Diğer Kategorileri Keşfedin' }}
                </h2>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($otherCategories as $otherCategory)
                        <a href="{{ route('blog.category', [app()->getLocale(), $otherCategory->getSlug()]) }}"
                           class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-center hover:bg-gray-100 hover:shadow-sm transition-all duration-200 group">
                            <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-gray-800 transition-colors duration-200">
                                <i class="fas fa-tag text-white"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900 group-hover:text-black transition-colors duration-200 text-sm mb-2">
                                {{ $otherCategory->getName() }}
                            </h3>
                            @if($otherCategory->posts_count ?? 0)
                                <span class="text-xs text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                                    {{ $otherCategory->posts_count }} {{ is_english() ? 'articles' : 'makale' }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sort Handler
    window.handleSort = function(sortValue) {
        const url = new URL(window.location);
        url.searchParams.set('sort', sortValue);
        window.location.href = url.toString();
    };
});
</script>
@endsection
