@extends('admin.layouts.app')

@section('page-title', 'Dashboard')
@section('page-description', 'Hoş geldiniz, ' . Auth::user()->name)

@section('content')

<!-- Quick Actions -->
<div class="mb-6 md:mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 md:p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Hızlı İşlemler</h2>
        <div class="grid grid-cols-2 gap-3 md:gap-4">
            <a href="{{ route('admin.categories.create') }}"
               class="flex items-center justify-center p-3 md:p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition-all duration-200 group border border-gray-200 hover:border-gray-300">
                <div class="text-center">
                    <i class="fas fa-plus text-xl md:text-2xl text-gray-700 group-hover:text-gray-900 mb-2"></i>
                    <p class="text-xs md:text-sm font-medium text-gray-700 group-hover:text-gray-900">Yeni Kategori</p>
                </div>
            </a>

            <a href="{{ route('admin.posts.create') }}"
               class="flex items-center justify-center p-3 md:p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition-all duration-200 group border border-gray-200 hover:border-gray-300">
                <div class="text-center">
                    <i class="fas fa-edit text-xl md:text-2xl text-gray-700 group-hover:text-gray-900 mb-2"></i>
                    <p class="text-xs md:text-sm font-medium text-gray-700 group-hover:text-gray-900">Yeni Blog</p>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8">

    <!-- Total Users -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 md:p-6 hover:shadow-md transition-all duration-200 hover:border-gray-300">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-gray-100 text-gray-700">
                <i class="fas fa-users text-lg md:text-xl"></i>
            </div>
            <div class="ml-4 min-w-0 flex-1">
                <h3 class="text-sm md:text-lg font-semibold text-gray-900 truncate">Toplam Kullanıcı</h3>
                <p class="text-xl md:text-2xl font-bold text-gray-900">{{ $stats['total_users'] ?? 0 }}</p>
                <p class="text-xs md:text-sm text-gray-600">Sistemde kayıtlı</p>
            </div>
        </div>
    </div>

    <!-- Active Categories -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 md:p-6 hover:shadow-md transition-all duration-200 hover:border-gray-300">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-gray-100 text-gray-700">
                <i class="fas fa-tags text-lg md:text-xl"></i>
            </div>
            <div class="ml-4 min-w-0 flex-1">
                <h3 class="text-sm md:text-lg font-semibold text-gray-900 truncate">Aktif Kategoriler</h3>
                <p class="text-xl md:text-2xl font-bold text-gray-900">{{ $stats['active_categories'] ?? 0 }}</p>
                <p class="text-xs md:text-sm text-gray-600">Yayında olan</p>
            </div>
        </div>
    </div>

    <!-- Total Posts -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 md:p-6 hover:shadow-md transition-all duration-200 hover:border-gray-300">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-gray-100 text-gray-700">
                <i class="fas fa-file-alt text-lg md:text-xl"></i>
            </div>
            <div class="ml-4 min-w-0 flex-1">
                <h3 class="text-sm md:text-lg font-semibold text-gray-900 truncate">Toplam Blog</h3>
                <p class="text-xl md:text-2xl font-bold text-gray-900">{{ $stats['total_posts'] ?? 0 }}</p>
                <p class="text-xs md:text-sm text-gray-600">Yazılmış yazı</p>
            </div>
        </div>
    </div>

    <!-- Published Posts -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 md:p-6 hover:shadow-md transition-all duration-200 hover:border-gray-300">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-gray-100 text-gray-700">
                <i class="fas fa-eye text-lg md:text-xl"></i>
            </div>
            <div class="ml-4 min-w-0 flex-1">
                <h3 class="text-sm md:text-lg font-semibold text-gray-900 truncate">Yayınlanan Blog</h3>
                <p class="text-xl md:text-2xl font-bold text-gray-900">{{ $stats['published_posts'] ?? 0 }}</p>
                <p class="text-xs md:text-sm text-gray-600">Yayında olan</p>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 mb-6 md:mb-8">
    <!-- Recent Posts -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-4 md:px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Son Blog Yazıları</h3>
                <a href="{{ route('admin.posts.index') }}" class="text-sm text-gray-700 hover:text-gray-900 font-medium transition-colors">
                    Tümünü Görüntüle <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
        <div class="p-4 md:p-6">
            @if(isset($stats['recent_posts']) && $stats['recent_posts']->count() > 0)
                <div class="space-y-4">
                    @foreach($stats['recent_posts'] as $post)
                        <a href="{{ route('admin.posts.edit', $post->id) }}" class="block">
                            <div class="flex items-start space-x-3 md:space-x-4 p-3 md:p-4 hover:bg-gray-50 rounded-lg transition-colors duration-200 border border-transparent hover:border-gray-200">
                                @if($post->featured_image)
                                    <img class="w-12 h-12 md:w-16 md:h-16 rounded-lg object-cover flex-shrink-0"
                                         src="{{ get_image($post->featured_image) }}"
                                         alt="{{ $post->title_tr }}">
                                @else
                                    <div class="w-12 h-12 md:w-16 md:h-16 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-file-alt text-gray-500"></i>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 truncate hover:text-gray-700 transition-colors">
                                        {{ $post->title_tr }}
                                    </h4>
                                    @if($post->excerpt_tr)
                                        <p class="text-sm text-gray-600 mt-1 line-clamp-2">
                                            {{ Str::limit($post->excerpt_tr, 80) }}
                                        </p>
                                    @endif
                                    <div class="flex flex-wrap items-center mt-2 gap-2 md:gap-4 text-xs text-gray-500">
                                        <span class="flex items-center">
                                            <i class="fas fa-calendar mr-1"></i>
                                            {{ $post->created_at->format('d.m.Y') }}
                                        </span>
                                        <span class="flex items-center">
                                            <i class="fas fa-eye mr-1"></i>
                                            {{ $post->view_count ?? 0 }}
                                        </span>
                                        <span class="px-2 py-1 rounded-full text-xs {{ $post->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ $post->is_published ? 'Yayında' : 'Taslak' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-alt text-2xl text-gray-500"></i>
                    </div>
                    <h4 class="text-lg font-medium text-gray-900 mb-2">Henüz blog yazısı yok</h4>
                    <p class="text-gray-600 mb-4">İlk blog yazınızı oluşturmak için başlayın.</p>
                    <a href="{{ route('admin.posts.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-black transition ease-in-out duration-150">
                        <i class="fas fa-plus mr-2"></i>
                        İlk Yazınızı Oluşturun
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Categories -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-4 md:px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Kategoriler</h3>
                <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-700 hover:text-gray-900 font-medium transition-colors">
                    Yönet <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
        <div class="p-4 md:p-6">
            @if(isset($stats['recent_categories']) && $stats['recent_categories']->count() > 0)
                <div class="space-y-3">
                    @foreach($stats['recent_categories'] as $category)
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="block">
                            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors duration-200 border border-transparent hover:border-gray-200">
                                <div class="flex items-center space-x-3 min-w-0 flex-1">
                                    @if($category->image)
                                        <img class="w-8 h-8 rounded object-cover flex-shrink-0"
                                             src="{{ get_image($category->image) }}"
                                             alt="{{ $category->getName() }}">
                                    @else
                                        <div class="w-8 h-8 bg-gray-100 rounded flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-tag text-gray-500 text-xs"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <h4 class="text-sm font-medium text-gray-900 truncate hover:text-gray-700 transition-colors">{{ $category->getName() }}</h4>
                                        <p class="text-xs text-gray-600">{{ $category->posts_count ?? 0 }} yazı</p>
                                    </div>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full flex-shrink-0 {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Pasif' }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-6">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-tags text-xl text-gray-500"></i>
                    </div>
                    <h4 class="text-sm font-medium text-gray-900 mb-2">Henüz kategori yok</h4>
                    <p class="text-xs text-gray-600 mb-3">İlk kategorinizi oluşturun.</p>
                    <a href="{{ route('admin.categories.create') }}"
                       class="inline-flex items-center px-3 py-2 bg-gray-900 border border-transparent rounded-md text-xs text-white hover:bg-black transition ease-in-out duration-150">
                        <i class="fas fa-plus mr-1"></i>
                        Kategori Oluştur
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function() {
    console.log('Dashboard loaded successfully');
});
</script>
@endpush
