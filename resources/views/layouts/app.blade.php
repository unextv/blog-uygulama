<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', e(config('app.name', 'Blog')))</title>
    @php
        $metaDescription = trim($__env->yieldContent('meta_description')) ?: e(config('app.description', __('A modern multilingual blog')));
        $canonical = $__env->yieldContent('canonical') ?: url()->current();
        $currentLocale = app()->getLocale();
        $altLocales = ['tr','en'];
        // Expect optional $alternates = ['tr' => url(...), 'en' => url(...)] from child views
    @endphp
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonical }}">

    {{-- hreflang alternates --}}
    @foreach(($alternates ?? []) as $loc => $href)
        <link rel="alternate" href="{{ $href }}" hreflang="{{ $loc }}">
    @endforeach
    @if(empty($alternates))
        <link rel="alternate" href="{{ url('/tr') }}" hreflang="tr">
        <link rel="alternate" href="{{ route('blog.index', ['locale' => 'en']) }}" hreflang="en">
        <link rel="alternate" href="{{ $canonical }}" hreflang="x-default">
    @endif

    {{-- Open Graph / Twitter --}}
    <meta property="og:locale" content="{{ $currentLocale }}">
    <meta property="og:type" content="@yield('og_type','website')">
    <meta property="og:title" content="@yield('title', e(config('app.name', 'Blog')))">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="{{ e(config('app.name', 'Blog')) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', e(config('app.name', 'Blog')))">
    <meta name="twitter:description" content="{{ $metaDescription }}">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @yield('head')
</head>
<body class="min-h-full bg-white text-gray-900 antialiased">
    <!-- Skip to content link -->
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:bg-black focus:text-white focus:px-4 focus:py-2 focus:rounded-lg focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition-all duration-200">
        @lang('Skip to content')
    </a>

    <!-- Header -->
    <header class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-40 backdrop-blur-sm bg-white/95 supports-[backdrop-filter]:bg-white/90">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo & Brand -->
                <div class="flex items-center">
                    @php
                        $homeUrl = $currentLocale === 'en' ? route('blog.index', ['locale' => 'en']) : url('/');
                    @endphp
                    <a href="{{ $homeUrl }}" class="flex items-center gap-3 group">
                        <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-black text-white shadow-sm group-hover:shadow-md transition-all duration-200">
                            <i class="fas fa-blog text-lg"></i>
                        </div>
                        <div class="hidden sm:block">
                            <span class="text-xl font-bold text-gray-900 group-hover:text-gray-700 transition-colors duration-200">
                                {{ e(config('app.name', 'Blog')) }}
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="{{ $homeUrl }}"
                       class="text-sm font-medium text-gray-700 hover:text-black transition-colors duration-200 px-3 py-2 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-home mr-2"></i>@lang('Home')
                    </a>
                    <a href="{{ $currentLocale === 'en' ? route('blog.index', ['locale'=>'en']) : url('/') }}#posts"
                       class="text-sm font-medium text-gray-700 hover:text-black transition-colors duration-200 px-3 py-2 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-newspaper mr-2"></i>@lang('Posts')
                    </a>
                </nav>

                <!-- Language Switcher & Mobile Menu -->
                <div class="flex items-center gap-3">
                    <!-- Language Switcher -->
                    <div class="flex rounded-lg border border-gray-300 shadow-sm overflow-hidden bg-white">
                        <a href="{{ url('/tr') }}"
                           hreflang="tr"
                           class="flex items-center px-3 py-2 text-xs font-medium transition-all duration-200 {{ $currentLocale==='tr' ? 'bg-black text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                            <img src="https://flagcdn.com/w20/tr.png" alt="TR" class="w-4 h-3 mr-1 rounded-sm">
                            TR
                        </a>
                        <a href="{{ route('blog.index', ['locale' => 'en']) }}"
                           hreflang="en"
                           class="flex items-center px-3 py-2 text-xs font-medium border-l border-gray-300 transition-all duration-200 {{ $currentLocale==='en' ? 'bg-black text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                            <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="w-4 h-3 mr-1 rounded-sm">
                            EN
                        </a>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button type="button"
                            class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-gray-700 hover:text-black hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black transition-all duration-200"
                            id="mobile-menu-button"
                            aria-expanded="false">
                        <span class="sr-only">@lang('Open main menu')</span>
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="md:hidden hidden border-t border-gray-200 bg-white" id="mobile-menu">
            <div class="px-4 pt-2 pb-3 space-y-1">
                <a href="{{ $homeUrl }}"
                   class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-black hover:bg-gray-50 rounded-lg transition-all duration-200">
                    <i class="fas fa-home mr-3 text-gray-500"></i>@lang('Home')
                </a>
                <a href="{{ $currentLocale === 'en' ? route('blog.index', ['locale'=>'en']) : url('/') }}#posts"
                   class="flex items-center px-3 py-2 text-base font-medium text-gray-700 hover:text-black hover:bg-gray-50 rounded-lg transition-all duration-200">
                    <i class="fas fa-newspaper mr-3 text-gray-500"></i>@lang('Posts')
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main id="main" class="flex-1 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
            <!-- Page Header (if provided) -->
            @hasSection('page-header')
                <div class="mb-8">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="px-6 py-8 sm:px-8">
                            @yield('page-header')
                        </div>
                    </div>
                </div>
            @endif

            <!-- Breadcrumb (if provided) -->
            @hasSection('breadcrumb')
                <nav class="mb-6" aria-label="Breadcrumb">
                    <div class="bg-white rounded-lg border border-gray-200 px-4 py-3">
                        @yield('breadcrumb')
                    </div>
                </nav>
            @endif

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-6">
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-center text-green-800">
                        <div class="flex">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <div>
                                <p class="font-medium">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-center text-red-800">
                        <div class="flex">
                            <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                            <div>
                                <p class="font-medium">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-6">
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 flex items-center text-yellow-800">
                        <div class="flex">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mr-3"></i>
                            <div>
                                <p class="font-medium">{{ session('warning') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-6">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex items-center text-blue-800">
                        <div class="flex">
                            <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                            <div>
                                <p class="font-medium">{{ session('info') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Content Area -->
            <div class="space-y-6">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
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
                            @lang('A modern multilingual blog platform with clean design and powerful features.')
                        </p>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 mb-4">@lang('Quick Links')</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ $homeUrl }}"
                                   class="text-sm text-gray-600 hover:text-black transition-colors duration-200 flex items-center group">
                                    <i class="fas fa-home mr-2 text-gray-400 group-hover:text-gray-600"></i>
                                    @lang('Home')
                                </a>
                            </li>
                            <li>
                                <a href="{{ $currentLocale === 'en' ? route('blog.index', ['locale'=>'en']) : url('/') }}#posts"
                                   class="text-sm text-gray-600 hover:text-black transition-colors duration-200 flex items-center group">
                                    <i class="fas fa-newspaper mr-2 text-gray-400 group-hover:text-gray-600"></i>
                                    @lang('Posts')
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Technical Links -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 mb-4">@lang('Technical')</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="/robots.txt"
                                   class="text-sm text-gray-600 hover:text-black transition-colors duration-200 flex items-center group"
                                   target="_blank">
                                    <i class="fas fa-robot mr-2 text-gray-400 group-hover:text-gray-600"></i>
                                    robots.txt
                                </a>
                            </li>
                            <li>
                                <a href="/sitemap.xml"
                                   class="text-sm text-gray-600 hover:text-black transition-colors duration-200 flex items-center group"
                                   target="_blank">
                                    <i class="fas fa-sitemap mr-2 text-gray-400 group-hover:text-gray-600"></i>
                                    sitemap.xml
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="py-6 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-sm text-gray-600">
                        &copy; {{ date('Y') }} {{ e(config('app.name','Blog')) }}. @lang('All rights reserved.')
                    </p>
                    <div class="flex items-center gap-4">
                        <!-- Language indicator -->
                        <div class="flex items-center gap-1 text-xs text-gray-500">
                            <i class="fas fa-globe mr-1"></i>
                            <span class="uppercase">{{ $currentLocale }}</span>
                        </div>
                        <!-- Powered by egegen -->
                        <div class="flex items-center gap-1 text-xs text-gray-500">
                            <span>@lang('Powered by')</span>
                            <a href="https://egegen.com" target="_blank" class="hover:text-black transition-colors duration-200 font-medium">
                                egegen
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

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
