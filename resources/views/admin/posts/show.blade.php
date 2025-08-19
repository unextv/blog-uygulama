@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="py-6 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Yazı Detayı</h1>
                    <p class="text-sm text-gray-600 mt-1">{{ $post->getTranslation('title') }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.posts.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition duration-150 ease-in-out">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Geri Dön
                    </a>
                    <a href="{{ route('admin.posts.edit', $post) }}"
                       class="inline-flex items-center px-4 py-2 bg-black border border-black rounded-md text-sm font-medium text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition duration-150 ease-in-out">
                        <i class="fas fa-edit mr-2"></i>
                        Düzenle
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="py-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <!-- Views -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-eye text-gray-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Görüntülenme</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($post->view_count ?? 0) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Comments -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-comments text-gray-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Yorumlar</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $post->comments_count ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <!-- Featured Status -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-star text-gray-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Durum</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ $post->is_featured ? 'Öne Çıkan' : 'Normal' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Publication Status -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-globe text-gray-600"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Yayın Durumu</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ $post->is_published ? 'Yayında' : 'Taslak' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Post Information -->
        <div class="pb-6">
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Yazı Bilgileri</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <!-- Category -->
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-600 mb-2">Kategori</span>
                        <div class="flex items-center">
                            @if($post->category->image)
                                <img class="w-8 h-8 rounded object-cover mr-3"
                                     src="{{ asset('storage/' . $post->category->image) }}"
                                     alt="{{ $post->category->getTranslation('name') }}">
                            @endif
                            <span class="text-gray-900 font-medium">{{ $post->category->getTranslation('name') }}</span>
                        </div>
                    </div>

                    <!-- Author -->
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-600 mb-2">Yazar</span>
                        <div class="flex items-center">
                            <img class="w-8 h-8 rounded-full object-cover mr-3"
                                 src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&color=000000&background=f3f4f6"
                                 alt="{{ $post->user->name }}">
                            <span class="text-gray-900 font-medium">{{ $post->user->name }}</span>
                        </div>
                    </div>

                    <!-- Created -->
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-600 mb-2">Oluşturma Tarihi</span>
                        <span class="text-gray-900 font-medium">{{ $post->created_at->format('d.m.Y H:i') }}</span>
                    </div>

                    <!-- Updated -->
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-600 mb-2">Son Güncelleme</span>
                        <span class="text-gray-900 font-medium">{{ $post->updated_at->format('d.m.Y H:i') }}</span>
                    </div>

                    <!-- Published -->
                    @if($post->published_at)
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-gray-600 mb-2">Yayınlanma Tarihi</span>
                        <span class="text-gray-900 font-medium">{{ $post->published_at->format('d.m.Y H:i') }}</span>
                    </div>
                    @endif

                    <!-- Tags -->
                    @if($post->tags && count($post->tags) > 0)
                    <div class="flex flex-col md:col-span-2 xl:col-span-3">
                        <span class="text-sm font-medium text-gray-600 mb-2">Etiketler</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($post->tags as $tag)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Content Tabs -->
        <div class="pb-6">
            <div class="bg-white border border-gray-200 rounded-lg">
                <!-- Tab Navigation -->
                <div class="border-b border-gray-200">
                    <nav class="flex space-x-8 px-6">
                        <button type="button"
                                class="content-tab py-4 px-1 border-b-2 font-medium text-sm focus:outline-none border-black text-black"
                                data-tab="tr">
                            <img src="https://flagcdn.com/w20/tr.png" alt="TR" class="inline-block w-5 h-4 mr-2">
                            Türkçe İçerik
                        </button>
                        @if($post->title_en || $post->content_en)
                        <button type="button"
                                class="content-tab py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none"
                                data-tab="en">
                            <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="inline-block w-5 h-4 mr-2">
                            English Content
                        </button>
                        @endif
                        <button type="button"
                                class="content-tab py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none"
                                data-tab="seo">
                            <i class="fas fa-search mr-2"></i>
                            SEO Bilgileri
                        </button>
                    </nav>
                </div>

                <!-- Tab Content -->
                <div class="p-6">
                    <!-- Turkish Content -->
                    <div id="tr-content" class="content-section">
                        <div class="grid grid-cols-1 xl:grid-cols-4 gap-8">
                            <!-- Main Content -->
                            <div class="xl:col-span-3">
                                <div class="space-y-8">
                                    <!-- Title & Slug -->
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $post->title_tr }}</h3>
                                        <p class="text-sm text-gray-600">
                                            <span class="font-medium">Slug:</span> {{ $post->slug_tr }}
                                        </p>
                                    </div>

                                    <!-- Excerpt -->
                                    @if($post->excerpt_tr)
                                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Özet</h4>
                                        <div class="prose max-w-none">
                                            <p class="text-gray-700 leading-relaxed">{{ $post->excerpt_tr }}</p>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Content -->
                                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-4">İçerik</h4>
                                        <div class="prose max-w-none prose-lg prose-gray">
                                            {!! $post->content_tr !!}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sidebar -->
                            <div class="xl:col-span-1">
                                <div class="space-y-6">
                                    <!-- Featured Image -->
                                    @if($post->featured_image)
                                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Öne Çıkan Görsel</h4>
                                        <div class="aspect-w-16 aspect-h-9 rounded-lg overflow-hidden">
                                            <img src="{{ asset('storage/' . $post->featured_image) }}"
                                                 alt="{{ $post->getTranslation('title') }}"
                                                 class="w-full h-48 object-cover rounded-lg border border-gray-200">
                                        </div>
                                    </div>
                                    @endif

                                    <!-- SEO Info TR -->
                                    @if($post->meta_title_tr || $post->meta_description_tr)
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-4">SEO Bilgileri (TR)</h4>
                                        <div class="space-y-4">
                                            @if($post->meta_title_tr)
                                            <div>
                                                <span class="text-sm font-medium text-gray-600">Meta Başlık:</span>
                                                <p class="text-sm text-gray-900 mt-1 p-3 bg-white border border-gray-200 rounded">{{ $post->meta_title_tr }}</p>
                                            </div>
                                            @endif
                                            @if($post->meta_description_tr)
                                            <div>
                                                <span class="text-sm font-medium text-gray-600">Meta Açıklama:</span>
                                                <p class="text-sm text-gray-900 mt-1 p-3 bg-white border border-gray-200 rounded">{{ $post->meta_description_tr }}</p>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- English Content -->
                    @if($post->title_en || $post->content_en)
                    <div id="en-content" class="content-section hidden">
                        <div class="grid grid-cols-1 xl:grid-cols-4 gap-8">
                            <!-- Main Content -->
                            <div class="xl:col-span-3">
                                <div class="space-y-8">
                                    <!-- Title & Slug -->
                                    @if($post->title_en)
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $post->title_en }}</h3>
                                        @if($post->slug_en)
                                        <p class="text-sm text-gray-600">
                                            <span class="font-medium">Slug:</span> {{ $post->slug_en }}
                                        </p>
                                        @endif
                                    </div>
                                    @endif

                                    <!-- Excerpt -->
                                    @if($post->excerpt_en)
                                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Excerpt</h4>
                                        <div class="prose max-w-none">
                                            <p class="text-gray-700 leading-relaxed">{{ $post->excerpt_en }}</p>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Content -->
                                    @if($post->content_en)
                                    <div class="bg-white border border-gray-200 rounded-lg p-6">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Content</h4>
                                        <div class="prose max-w-none prose-lg prose-gray">
                                            {!! $post->content_en !!}
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Sidebar -->
                            <div class="xl:col-span-1">
                                <!-- SEO Info EN -->
                                @if($post->meta_title_en || $post->meta_description_en)
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-4">SEO Information (EN)</h4>
                                    <div class="space-y-4">
                                        @if($post->meta_title_en)
                                        <div>
                                            <span class="text-sm font-medium text-gray-600">Meta Title:</span>
                                            <p class="text-sm text-gray-900 mt-1 p-3 bg-white border border-gray-200 rounded">{{ $post->meta_title_en }}</p>
                                        </div>
                                        @endif
                                        @if($post->meta_description_en)
                                        <div>
                                            <span class="text-sm font-medium text-gray-600">Meta Description:</span>
                                            <p class="text-sm text-gray-900 mt-1 p-3 bg-white border border-gray-200 rounded">{{ $post->meta_description_en }}</p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- SEO Information -->
                    <div id="seo-content" class="content-section hidden">
                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
                            <!-- Turkish SEO -->
                            <div class="bg-white border border-gray-200 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                    <img src="https://flagcdn.com/w20/tr.png" alt="TR" class="inline-block w-5 h-4 mr-2">
                                    Türkçe SEO
                                </h4>
                                <div class="space-y-6">
                                    <div>
                                        <span class="text-sm font-medium text-gray-600">Meta Başlık:</span>
                                        <div class="mt-2 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                            <p class="text-sm text-gray-900">{{ $post->meta_title_tr ?: $post->title_tr }}</p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Uzunluk: {{ strlen($post->meta_title_tr ?: $post->title_tr) }} karakter
                                                @if(strlen($post->meta_title_tr ?: $post->title_tr) > 60)
                                                    <span class="text-red-500">(Çok uzun)</span>
                                                @elseif(strlen($post->meta_title_tr ?: $post->title_tr) < 30)
                                                    <span class="text-yellow-500">(Kısa)</span>
                                                @else
                                                    <span class="text-green-500">(İyi)</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="text-sm font-medium text-gray-600">Meta Açıklama:</span>
                                        <div class="mt-2 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                            <p class="text-sm text-gray-900">{{ $post->meta_description_tr ?: $post->excerpt_tr ?: 'Açıklama yok' }}</p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Uzunluk: {{ strlen($post->meta_description_tr ?: $post->excerpt_tr ?: '') }} karakter
                                                @if(strlen($post->meta_description_tr ?: $post->excerpt_tr ?: '') > 160)
                                                    <span class="text-red-500">(Çok uzun)</span>
                                                @elseif(strlen($post->meta_description_tr ?: $post->excerpt_tr ?: '') < 120)
                                                    <span class="text-yellow-500">(Kısa)</span>
                                                @else
                                                    <span class="text-green-500">(İyi)</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="text-sm font-medium text-gray-600">URL:</span>
                                        <div class="mt-2 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                            <p class="text-sm text-blue-600 font-mono break-all">/{{ $post->slug_tr }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- English SEO -->
                            @if($post->title_en || $post->meta_title_en)
                            <div class="bg-white border border-gray-200 rounded-lg p-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                    <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="inline-block w-5 h-4 mr-2">
                                    English SEO
                                </h4>
                                <div class="space-y-6">
                                    <div>
                                        <span class="text-sm font-medium text-gray-600">Meta Title:</span>
                                        <div class="mt-2 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                            <p class="text-sm text-gray-900">{{ $post->meta_title_en ?: $post->title_en ?: 'No title' }}</p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Length: {{ strlen($post->meta_title_en ?: $post->title_en ?: '') }} characters
                                                @if(strlen($post->meta_title_en ?: $post->title_en ?: '') > 60)
                                                    <span class="text-red-500">(Too long)</span>
                                                @elseif(strlen($post->meta_title_en ?: $post->title_en ?: '') < 30)
                                                    <span class="text-yellow-500">(Short)</span>
                                                @else
                                                    <span class="text-green-500">(Good)</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="text-sm font-medium text-gray-600">Meta Description:</span>
                                        <div class="mt-2 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                            <p class="text-sm text-gray-900">{{ $post->meta_description_en ?: $post->excerpt_en ?: 'No description' }}</p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Length: {{ strlen($post->meta_description_en ?: $post->excerpt_en ?: '') }} characters
                                                @if(strlen($post->meta_description_en ?: $post->excerpt_en ?: '') > 160)
                                                    <span class="text-red-500">(Too long)</span>
                                                @elseif(strlen($post->meta_description_en ?: $post->excerpt_en ?: '') < 120)
                                                    <span class="text-yellow-500">(Short)</span>
                                                @else
                                                    <span class="text-green-500">(Good)</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    @if($post->slug_en)
                                    <div>
                                        <span class="text-sm font-medium text-gray-600">URL:</span>
                                        <div class="mt-2 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                            <p class="text-sm text-blue-600 font-mono break-all">/en/{{ $post->slug_en }}</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Search Engine Preview -->
                        <div class="mt-8">
                            <h4 class="text-lg font-semibold text-gray-900 mb-6">Arama Motoru Önizleme</h4>
                            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                                <!-- Turkish Preview -->
                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <h5 class="font-semibold text-gray-900 mb-4 flex items-center">
                                        <img src="https://flagcdn.com/w20/tr.png" alt="TR" class="inline-block w-5 h-4 mr-2">
                                        Google Türkçe Önizleme
                                    </h5>
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                        <h6 class="text-lg text-blue-600 hover:underline cursor-pointer truncate mb-1">
                                            {{ $post->meta_title_tr ?: $post->title_tr }}
                                        </h6>
                                        <p class="text-sm text-green-700 mb-2">
                                            site.com › {{ $post->slug_tr }}
                                        </p>
                                        <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">
                                            {{ $post->meta_description_tr ?: $post->excerpt_tr ?: 'Açıklama yok' }}
                                        </p>
                                    </div>
                                </div>

                                <!-- English Preview -->
                                @if($post->title_en)
                                <div class="bg-white border border-gray-200 rounded-lg p-6">
                                    <h5 class="font-semibold text-gray-900 mb-4 flex items-center">
                                        <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="inline-block w-5 h-4 mr-2">
                                        Google English Preview
                                    </h5>
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                        <h6 class="text-lg text-blue-600 hover:underline cursor-pointer truncate mb-1">
                                            {{ $post->meta_title_en ?: $post->title_en }}
                                        </h6>
                                        <p class="text-sm text-green-700 mb-2">
                                            site.com › en › {{ $post->slug_en ?: 'post' }}
                                        </p>
                                        <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">
                                            {{ $post->meta_description_en ?: $post->excerpt_en ?: 'No description' }}
                                        </p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Content tabs functionality
    $('.content-tab').on('click', function() {
        const tab = $(this).data('tab');

        // Update tab styles
        $('.content-tab').removeClass('border-black text-black').addClass('border-transparent text-gray-500');
        $(this).removeClass('border-transparent text-gray-500').addClass('border-black text-black');

        // Show/hide content sections
        $('.content-section').addClass('hidden');
        $(`#${tab}-content`).removeClass('hidden');
    });

    // Initialize tooltips if needed
    $('[data-tooltip]').each(function() {
        $(this).attr('title', $(this).data('tooltip'));
    });
});
</script>
@endpush
