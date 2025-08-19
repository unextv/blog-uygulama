@extends('layouts.app')

@section('title', $post->getMetaTitle() ?: $post->getTitle() . ' - ' . e(config('app.name', 'Blog')))
@section('meta_description', $post->getMetaDescription() ?: truncateText(strip_tags($post->getContent()), 160))
@section('og_title', $post->getTitle())
@section('og_description', $post->getMetaDescription() ?: truncateText(strip_tags($post->getContent()), 160))
@section('og_image', $post->featured_image ? get_image($post->featured_image) : asset('images/default-og.jpg'))
@section('og_type', 'article')
@section('canonical', url()->current())
@php
    // hreflang alternates only for languages where the post truly exists
    $alternates = [];
    if (!empty($post->slug_tr) && !empty($post->title_tr) && !empty($post->content_tr)) {
        $alternates['tr'] = route('blog.show', ['locale' => 'tr', 'slug' => $post->slug_tr]);
    }
    if (!empty($post->slug_en) && !empty($post->title_en) && !empty($post->content_en)) {
        $alternates['en'] = route('blog.show', ['locale' => 'en', 'slug' => $post->slug_en]);
    }
@endphp

@section('breadcrumb')
    <ol class="flex items-center space-x-2 text-sm">
        <li>
            <a href="{{ route('blog.index', app()->getLocale()) }}"
               class="flex items-center text-gray-600 hover:text-black transition-colors duration-200">
                <i class="fas fa-home mr-2"></i>
                {{ __('general.blog') }}
            </a>
        </li>
        @if($post->category)
            <li class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                <a href="{{ route('blog.category', [app()->getLocale(), $post->category->getSlug()]) }}"
                   class="text-gray-600 hover:text-black transition-colors duration-200">
                    {{ $post->category->getName() }}
                </a>
            </li>
        @endif
        <li class="flex items-center">
            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
            <span class="text-gray-500 truncate">{{ truncateText($post->getTitle(), 50) }}</span>
        </li>
    </ol>
@endsection

@section('content')
    <!-- Article Container -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Article Header -->
        <div class="px-6 py-8 sm:px-8 border-b border-gray-200">
            <!-- Category & Featured Badge -->
            <div class="flex items-center flex-wrap gap-3 mb-6">
                @if($post->category)
                    <a href="{{ route('blog.category', [app()->getLocale(), $post->category->getSlug()]) }}"
                       class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-300 transition-all duration-200">
                        <i class="fas fa-folder mr-2 text-gray-500"></i>
                        {{ $post->category->getName() }}
                    </a>
                @endif

                @if($post->is_featured)
                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-medium bg-black text-white">
                        <i class="fas fa-star mr-2"></i>
                        {{ is_english() ? 'Featured Article' : 'Öne Çıkan Makale' }}
                    </span>
                @endif
            </div>

            <!-- Title -->
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-6 leading-tight">
                {{ $post->getTitle() }}
            </h1>

            <!-- Meta Information -->
            <div class="flex flex-wrap items-center gap-6 text-sm text-gray-600 mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
                <div class="flex items-center">
                    <i class="fas fa-calendar mr-2 text-gray-500"></i>
                    <time datetime="{{ $post->published_at->toISOString() }}">
                        {{ date_tr($post->published_at, 'd F Y, H:i') }}
                    </time>
                </div>

                <div class="flex items-center">
                    <i class="fas fa-eye mr-2 text-gray-500"></i>
                    <span>{{ $post->view_count }} {{ __('general.views') }}</span>
                </div>

                @if($post->user)
                    <div class="flex items-center">
                        <i class="fas fa-user mr-2 text-gray-500"></i>
                        <span>{{ $post->user->name }}</span>
                    </div>
                @endif
            </div>

            <!-- Social Share -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                <span class="text-sm font-semibold text-gray-700 flex items-center">
                    <i class="fas fa-share-alt mr-2"></i>
                    {{ __('general.share') }}:
                </span>
                <div class="flex flex-wrap gap-2">
                    <button onclick="shareOnTwitter()"
                            class="inline-flex items-center px-3 py-1.5 bg-black text-white rounded-lg hover:bg-gray-800 transition-all duration-200 text-sm">
                        <i class="fab fa-twitter mr-2"></i>
                        Twitter
                    </button>

                    <button onclick="shareOnFacebook()"
                            class="inline-flex items-center px-3 py-1.5 bg-black text-white rounded-lg hover:bg-gray-800 transition-all duration-200 text-sm">
                        <i class="fab fa-facebook mr-2"></i>
                        Facebook
                    </button>

                    <button onclick="copyToClipboard()"
                            class="inline-flex items-center px-3 py-1.5 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all duration-200 text-sm">
                        <i class="fas fa-copy mr-2"></i>
                        {{ __('general.copy') ?? 'Copy' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Featured Image -->
        @if($post->featured_image)
            <div class="px-6 pb-6 sm:px-8">
                <div class="aspect-video bg-gray-200 rounded-lg overflow-hidden border border-gray-200">
                    <img src="{{ get_image($post->featured_image) }}"
                         alt="{{ $post->getTitle() }}"
                         class="w-full h-full object-cover"
                         loading="lazy">
                </div>
            </div>
        @endif

        <!-- Article Content -->
        <div class="px-6 pb-8 sm:px-8">
            <div class="prose prose-lg max-w-none prose-headings:text-gray-900 prose-headings:font-bold prose-p:text-gray-700 prose-p:leading-relaxed prose-a:text-black prose-a:underline prose-strong:text-gray-900 prose-img:rounded-lg prose-img:border prose-img:border-gray-200">
                {!! $post->getContent() !!}
            </div>
        </div>

        <!-- Tags -->
        @if($post->tags && count($post->tags) > 0)
            <div class="px-6 pb-6 sm:px-8 border-t border-gray-200 pt-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-tags mr-2 text-gray-600"></i>
                    {{ __('general.tags') }}
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($post->tags as $tag)
                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-medium bg-gray-100 text-gray-700 border border-gray-300">
                            <i class="fas fa-tag mr-1 text-gray-500"></i>
                            {{ $tag }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Author Info -->
        @if($post->user)
            <div class="px-6 pb-8 sm:px-8 border-t border-gray-200 pt-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-user mr-2 text-gray-600"></i>
                    {{ __('general.author') }}
                </h3>
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center">
                        <span class="text-white text-lg font-bold">
                            {{ substr($post->user->name, 0, 1) }}
                        </span>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-lg font-bold text-gray-900">{{ $post->user->name }}</h4>
                        <p class="text-gray-600">{{ __('general.author') }}</p>
                        @if($post->user->bio ?? false)
                            <p class="text-gray-700 mt-2 text-sm">{{ $post->user->bio }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Related Posts -->
    @if(isset($relatedPosts) && $relatedPosts->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-newspaper mr-3 text-gray-600"></i>
                    {{ is_english() ? 'Related Articles' : 'İlgili Makaleler' }}
                </h2>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($relatedPosts as $relatedPost)
                        <article class="bg-gray-50 rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200 group">
                            @if($relatedPost->featured_image)
                                <div class="aspect-video bg-gray-200 overflow-hidden">
                                    <img src="{{ get_image($relatedPost->featured_image) }}"
                                         alt="{{ $relatedPost->getTitle() }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                         loading="lazy">
                                </div>
                            @endif

                            <div class="p-4">
                                <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-black transition-colors duration-200">
                                    <a href="{{ route('blog.show', [app()->getLocale(), $relatedPost->getSlug()]) }}">
                                        {{ $relatedPost->getTitle() }}
                                    </a>
                                </h3>

                                @if($relatedPost->getExcerpt())
                                    <p class="text-gray-600 mb-3 line-clamp-2 text-sm">
                                        {{ truncateText($relatedPost->getExcerpt(), 100) }}
                                    </p>
                                @endif

                                <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar mr-1"></i>
                                        <time datetime="{{ $relatedPost->published_at->toISOString() }}">
                                            {{ date_tr($relatedPost->published_at, 'd M Y') }}
                                        </time>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-eye mr-1"></i>
                                        <span>{{ $relatedPost->view_count }}</span>
                                    </div>
                                </div>

                                <a href="{{ route('blog.show', [app()->getLocale(), $relatedPost->getSlug()]) }}"
                                   class="inline-flex items-center justify-center w-full px-4 py-2 rounded-lg bg-black text-white font-medium hover:bg-gray-800 transition-colors duration-200 text-sm">
                                    {{ __('general.read_more') }}
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        function shareOnTwitter() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent('{{ $post->getTitle() }}');
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
        }

        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
        }

        function copyToClipboard() {
            navigator.clipboard.writeText(window.location.href).then(function() {
                const button = event.target.closest('button');
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check mr-2"></i>{{ is_english() ? "Copied!" : "Kopyalandı!" }}';
                button.classList.add('bg-green-600', 'hover:bg-green-700');
                button.classList.remove('bg-gray-600', 'hover:bg-gray-700');

                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('bg-green-600', 'hover:bg-green-700');
                    button.classList.add('bg-gray-600', 'hover:bg-gray-700');
                }, 2000);
            });
        }
    </script>
@endpush
