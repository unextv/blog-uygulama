@extends('layouts.app')

@section('title', (is_english() ? 'Blog' : 'Blog') . ' - ' . e(config('app.name', 'Blog')))
@section('meta_description', is_english() ? 'Latest blog posts and articles' : 'En son blog yazıları ve makaleler')
@section('og_title', (is_english() ? 'Blog' : 'Blog') . ' - ' . e(config('app.name', 'Blog')))
@section('og_description', is_english() ? 'Latest blog posts and articles' : 'En son blog yazıları ve makaleler')
@section('canonical', url()->current())
@php
    // hreflang alternates for index
    $alternates = [
        'tr' => route('blog.index', ['locale' => 'tr']),
        'en' => route('blog.index', ['locale' => 'en'])
    ];
@endphp

@section('page-header')
    <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            {{ is_english() ? 'Welcome to Our Blog' : 'Bloguma Hoş Geldiniz' }}
        </h1>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto">
            {{ is_english() ? 'Discover amazing articles, insights, and stories from our community of writers and experts.' : 'Yazarlarımız ve uzmanlarımızın harika makalelerini, görüşlerini ve hikayelerini keşfedin.' }}
        </p>
    </div>
@endsection

@section('content')
    <!-- Categories Filter -->
    @if(isset($categories) && $categories->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center">
                        <i class="fas fa-filter mr-2 text-gray-600"></i>
                        {{ __('general.categories') }}
                    </h2>
                    <button class="md:hidden inline-flex items-center gap-2 text-gray-700 hover:text-black px-3 py-1.5 rounded-lg hover:bg-gray-100 transition-all duration-200"
                            id="category-toggle">
                        <i class="fas fa-chevron-down text-sm"></i>
                        {{ __('general.filter') ?? 'Filter' }}
                    </button>
                </div>
            </div>

            <div class="p-6">
                <div class="flex flex-wrap gap-3" id="category-list">
                    <a href="{{ route('blog.index', app()->getLocale()) }}"
                       class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ !request()->has('category') ? 'bg-black text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-300' }}">
                        <i class="fas fa-home mr-2"></i>
                        {{ __('general.all') ?? 'All' }}
                    </a>

                    @foreach($categories as $category)
                        <a href="{{ route('blog.category', [app()->getLocale(), $category->getSlug()]) }}"
                           class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->route('categorySlug') === $category->getSlug() ? 'bg-black text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-300' }}">
                            <i class="fas fa-tag mr-2 text-xs"></i>
                            {{ $category->getName() }}
                            @if($category->posts_count ?? 0)
                                <span class="ml-2 text-xs {{ request()->route('categorySlug') === $category->getSlug() ? 'bg-white/20' : 'bg-gray-200' }} px-2 py-1 rounded-full">{{ $category->posts_count }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Blog Posts -->
    @if($posts->count() > 0)
        <!-- Featured Post -->
        @if($posts->first() && $posts->first()->is_featured)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
                <div class="lg:flex">
                    @if($posts->first()->featured_image)
                        <div class="lg:w-3/5">
                            <div class="h-80 lg:h-full bg-gray-200 overflow-hidden">
                                <img src="{{ get_image($posts->first()->featured_image) }}"
                                     alt="{{ $posts->first()->getTitle() }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                     loading="lazy">
                            </div>
                        </div>
                    @endif

                    <div class="p-6 lg:p-8 {{ $posts->first()->featured_image ? 'lg:w-2/5' : 'w-full' }}">
                        <div class="flex items-center flex-wrap gap-3 mb-4">
                            <span class="inline-flex items-center bg-black text-white px-3 py-1.5 rounded-lg text-sm font-medium">
                                <i class="fas fa-star mr-2"></i>
                                {{ is_english() ? 'Featured' : 'Öne Çıkan' }}
                            </span>
                            @if($posts->first()->category)
                                <span class="inline-flex items-center bg-gray-100 text-gray-700 px-3 py-1.5 rounded-lg text-sm font-medium border border-gray-300">
                                    <i class="fas fa-tag mr-2 text-gray-500"></i>
                                    {{ $posts->first()->category->getName() }}
                                </span>
                            @endif
                        </div>

                        <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-4 leading-tight hover:text-black transition-colors duration-200">
                            <a href="{{ route('blog.show', [app()->getLocale(), $posts->first()->getSlug()]) }}">
                                {{ $posts->first()->getTitle() }}
                            </a>
                        </h2>

                        @if($posts->first()->getExcerpt())
                            <p class="text-gray-600 mb-6 text-base leading-relaxed">
                                {{ truncateText($posts->first()->getExcerpt(), 250) }}
                            </p>
                        @endif

                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-sm text-gray-500 space-x-4">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar mr-2"></i>
                                    <time datetime="{{ $posts->first()->published_at->toISOString() }}">
                                        {{ date_tr($posts->first()->published_at, 'd F Y') }}
                                    </time>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-eye mr-2"></i>
                                    <span>{{ $posts->first()->view_count }} {{ __('general.views') ?? 'views' }}</span>
                                </div>
                            </div>

                            <a href="{{ route('blog.show', [app()->getLocale(), $posts->first()->getSlug()]) }}"
                               class="inline-flex items-center justify-center px-6 py-2.5 rounded-lg bg-black text-white font-medium hover:bg-gray-800 transition-colors duration-200">
                                {{ __('general.read_more') ?? 'Read More' }}
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif


        <!-- Regular Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $skipFirst = $posts->first() && $posts->first()->is_featured;
                $regularPosts = $skipFirst ? $posts->skip(1) : $posts;
            @endphp
            @foreach($regularPosts as $post)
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
                        <!-- Category & Featured Badge -->
                        <div class="flex items-center justify-between mb-3">
                            @if($post->category)
                                <span class="inline-flex items-center bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg text-xs font-medium border border-gray-300">
                                    <i class="fas fa-tag mr-1.5 text-gray-500"></i>
                                    {{ $post->category->getName() }}
                                </span>
                            @endif

                            @if($post->is_featured)
                                <span class="inline-flex items-center bg-black text-white px-2.5 py-1 rounded-lg text-xs font-medium">
                                    <i class="fas fa-star mr-1"></i>
                                    {{ is_english() ? 'Featured' : 'Öne Çıkan' }}
                                </span>
                            @endif
                        </div>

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
                                <i class="fas fa-calendar mr-1.5"></i>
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
                    {{ $posts->links() }}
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
                    {{ is_english() ? 'No posts found' : 'Henüz hiç yazı bulunmuyor' }}
                </h3>
                <p class="text-gray-600 mb-8 text-base leading-relaxed">
                    {{ is_english() ? 'Check back later for new content or try browsing different categories.' : 'Yeni içerikler için daha sonra tekrar kontrol edin veya farklı kategorilere göz atın.' }}
                </p>
                <a href="{{ route('blog.index', app()->getLocale()) }}"
                   class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-black text-white font-medium hover:bg-gray-800 transition-colors duration-200">
                    <i class="fas fa-home mr-2"></i>
                    {{ is_english() ? 'Browse All Posts' : 'Tüm Yazılara Göz At' }}
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const categoryToggle = document.getElementById('category-toggle');
    const categoryList = document.getElementById('category-list');

    if (categoryToggle && categoryList) {
        if (window.innerWidth < 768) {
            categoryList.classList.add('hidden');
        }

        categoryToggle.addEventListener('click', function() {
            categoryList.classList.toggle('hidden');
            const icon = this.querySelector('i');
            if (categoryList.classList.contains('hidden')) {
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            } else {
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            }
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                categoryList.classList.remove('hidden');
            } else {
                categoryList.classList.add('hidden');
                const icon = categoryToggle.querySelector('i');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        });
    }
});
</script>
@endsection
