<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', e(config('app.name', 'Blog')))</title>
    <meta name="description" content="@yield('description', __('A modern multilingual blog'))">
    <meta name="keywords" content="@yield('keywords', 'blog, egegen, multilingual')">

    <!-- Canonical & Hreflang -->
    @php
        $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();
    @endphp
    <link rel="canonical" href="{{ $canonical }}">
    @foreach(($alternates ?? []) as $loc => $href)
        <link rel="alternate" href="{{ $href }}" hreflang="{{ $loc }}">
    @endforeach
    @if(empty($alternates))
        <link rel="alternate" href="{{ route('blog.index', ['locale' => 'tr']) }}" hreflang="tr">
        <link rel="alternate" href="{{ route('blog.index', ['locale' => 'en']) }}" hreflang="en">
        <link rel="alternate" href="{{ $canonical }}" hreflang="x-default">
    @endif

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('og_title', e(config('app.name', 'Blog')))">
    <meta property="og:description" content="@yield('og_description', __('A modern multilingual blog'))">
    <meta property="og:image" content="@yield('og_image', asset('images/default-og.jpg'))">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:type" content="@yield('og_type', 'website')">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @stack('styles')
    @yield('head')
</head>
<body class="min-h-full bg-white text-gray-900 antialiased">
    <!-- Skip to content link -->
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:bg-black focus:text-white focus:px-4 focus:py-2 focus:rounded-lg focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition-all duration-200">
        {{ __('general.skip_to_content') ?? 'Skip to content' }}
    </a>

    <!-- Header -->
    <header class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-40 backdrop-blur-sm bg-white/95 supports-[backdrop-filter]:bg-white/90">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('blog.index', app()->getLocale()) }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 bg-black rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-sm group-hover:shadow-md transition-all duration-200">
                            <i class="fas fa-blog"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-900 group-hover:text-gray-700 transition-colors duration-200">
                            {{ e(config('app.name', 'Blog')) }}
                        </span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('blog.index', app()->getLocale()) }}"
                       class="text-sm font-medium text-gray-700 hover:text-black transition-colors duration-200 px-3 py-2 rounded-lg hover:bg-gray-50 flex items-center {{ request()->routeIs('blog.index') ? 'text-black bg-gray-50' : '' }}">
                        <i class="fas fa-home mr-2"></i>
                        {{ __('general.blog') }}
                    </a>

                    <!-- Categories Dropdown -->
                    @if(isset($categories) && $categories->count() > 0)
                        <div class="relative group">
                            <button class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-black transition-all duration-200 px-3 py-2 rounded-lg hover:bg-gray-50">
                                <i class="fas fa-folder mr-1"></i>
                                <span>{{ __('general.categories') }}</span>
                                <i class="fas fa-chevron-down text-xs transform group-hover:rotate-180 transition-transform duration-200"></i>
                            </button>

                            <div class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-gray-200 overflow-hidden">
                                <div class="py-2">
                                    @foreach($categories as $category)
                                        <a href="{{ route('blog.category', [app()->getLocale(), $category->getSlug()]) }}"
                                           class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-black transition-all duration-200">
                                            <i class="fas fa-tag mr-3 text-gray-400"></i>
                                            <span class="flex-1">{{ $category->getName() }}</span>
                                            @if($category->posts_count ?? 0)
                                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">{{ $category->posts_count }}</span>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Language Switcher & Mobile Menu -->
                <div class="flex items-center gap-3">
                    <!-- Language Switcher -->
                    <div class="flex rounded-lg border border-gray-300 shadow-sm overflow-hidden bg-white">
                        @php $currentLocale = app()->getLocale(); @endphp
                        <a href="{{ route('blog.index', ['locale' => 'tr']) }}"
                           class="flex items-center px-3 py-2 text-xs font-medium transition-all duration-200 {{ $currentLocale==='tr' ? 'bg-black text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                            <img src="https://flagcdn.com/w20/tr.png" alt="TR" class="w-4 h-3 mr-1 rounded-sm">
                            TR
                        </a>
                        <a href="{{ route('blog.index', ['locale' => 'en']) }}"
                           class="flex items-center px-3 py-2 text-xs font-medium border-l border-gray-300 transition-all duration-200 {{ $currentLocale==='en' ? 'bg-black text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                            <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="w-4 h-3 mr-1 rounded-sm">
                            EN
                        </a>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-gray-700 hover:text-black hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black transition-all duration-200"
                            id="mobile-menu-button"
                            aria-expanded="false"
                            aria-controls="mobile-menu">
                        <span class="sr-only">{{ __('general.open_menu') ?? 'Open main menu' }}</span>
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div class="md:hidden hidden border-t border-gray-200 bg-white" id="mobile-menu">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ route('blog.index', app()->getLocale()) }}"
                       class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-black hover:bg-gray-50 rounded-lg transition-all duration-200">
                        <i class="fas fa-home mr-3 text-gray-500"></i>
                        {{ __('general.blog') }}
                    </a>

                    @if(isset($categories) && $categories->count() > 0)
                        <div class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider border-t border-gray-200 mt-2 pt-2">
                            {{ __('general.categories') }}
                        </div>
                        @foreach($categories as $category)
                            <a href="{{ route('blog.category', [app()->getLocale(), $category->getSlug()]) }}"
                               class="flex items-center px-3 py-2 text-sm text-gray-700 hover:text-black hover:bg-gray-50 rounded-lg transition-all duration-200 ml-3">
                                <i class="fas fa-tag mr-2 text-gray-400"></i>
                                {{ $category->getName() }}
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main id="main" class="flex-1 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Footer Content -->
            <div class="py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Brand Section -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-black text-white">
                                <i class="fas fa-blog text-lg"></i>
                            </div>
                            <span class="text-xl font-bold text-gray-900">{{ e(config('app.name', 'Blog')) }}</span>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            {{ is_english() ? 'Discover insightful articles, cutting-edge technology updates, and expert perspectives on our modern blog platform.' : 'Modern blog platformumuzda değerli makaleler, yenilikçi teknoloji güncellemeleri ve uzman görüşlerini keşfedin.' }}
                        </p>
                        <div class="flex space-x-3">
                            <!-- Social Media Icons -->
                            <a href="#" class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center hover:bg-black hover:text-white transition-all duration-200">
                                <i class="fab fa-twitter text-sm"></i>
                            </a>
                            <a href="#" class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center hover:bg-black hover:text-white transition-all duration-200">
                                <i class="fab fa-facebook text-sm"></i>
                            </a>
                            <a href="#" class="w-8 h-8 bg-gray-200 rounded-lg flex items-center justify-center hover:bg-black hover:text-white transition-all duration-200">
                                <i class="fab fa-instagram text-sm"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 mb-4">{{ __('general.categories') }}</h3>
                        @if(isset($categories) && $categories->count() > 0)
                            <ul class="space-y-2">
                                @foreach($categories->take(6) as $category)
                                    <li>
                                        <a href="{{ route('blog.category', [app()->getLocale(), $category->getSlug()]) }}"
                                           class="text-sm text-gray-600 hover:text-black transition-colors duration-200 flex items-center group">
                                            <i class="fas fa-tag mr-2 text-gray-400 group-hover:text-gray-600"></i>
                                            {{ $category->getName() }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <!-- Language Links -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 mb-4">{{ __('general.language') }}</h3>
                        <div class="space-y-2">
                            <a href="{{ route('blog.index', ['locale' => 'tr']) }}"
                               class="flex items-center text-sm text-gray-600 hover:text-black transition-colors duration-200 group">
                                <img src="https://flagcdn.com/w20/tr.png" alt="TR" class="w-4 h-3 mr-2 rounded-sm group-hover:scale-110 transition-transform duration-200">
                                {{ __('general.turkish') ?? 'Türkçe' }}
                            </a>
                            <a href="{{ route('blog.index', ['locale' => 'en']) }}"
                               class="flex items-center text-sm text-gray-600 hover:text-black transition-colors duration-200 group">
                                <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="w-4 h-3 mr-2 rounded-sm group-hover:scale-110 transition-transform duration-200">
                                {{ __('general.english') ?? 'English' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="py-6 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-gray-600">
                        &copy; {{ date('Y') }} {{ e(config('app.name','Blog')) }}.
                        {{ is_english() ? 'All rights reserved.' : 'Tüm hakları saklıdır.' }}
                    </p>
                    <div class="flex items-center gap-4">
                        <a href="#" class="text-sm text-gray-600 hover:text-black transition-colors duration-200">
                            {{ is_english() ? 'Privacy Policy' : 'Gizlilik Politikası' }}
                        </a>
                        <a href="#" class="text-sm text-gray-600 hover:text-black transition-colors duration-200">
                            {{ is_english() ? 'Terms of Service' : 'Kullanım Şartları' }}
                        </a>
                        <!-- Powered by egegen -->
                        <div class="flex items-center gap-1 text-xs text-gray-500">
                            <span>{{ is_english() ? 'Powered by' : 'Destekleyen' }}</span>
                            <a href="https://egegen.com" target="_blank" class="hover:text-black transition-colors duration-200 font-medium">
                                egegen
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';

                    mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
                    mobileMenu.classList.toggle('hidden');

                    const icon = mobileMenuButton.querySelector('i');
                    if (icon) {
                        icon.className = isExpanded ? 'fas fa-bars text-lg' : 'fas fa-times text-lg';
                    }
                });
            }
        });
    </script>
</body>
</html>
