@extends('admin.layouts.app')

@section('title', 'Yazı Düzenle')
@section('page-title', 'Yazı Düzenle')
@section('page-description', 'Blog yazısını düzenleyin ve içerik bilgilerini güncelleyin.')

@section('page-actions')
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
    <a href="{{ route('admin.posts.index') }}"
       class="inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 rounded-lg font-medium text-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition-all duration-200 btn-hover-effect">
        <i class="fas fa-arrow-left mr-2 text-xs"></i>
        <span>Geri Dön</span>
    </a>
    <button type="submit" form="post-form" name="action" value="save"
            class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-700 border border-gray-700 rounded-lg font-medium text-sm text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 btn-hover-effect">
        <i class="fas fa-save mr-2 text-xs"></i>
        <span>Güncelle</span>
    </button>
    @if(!$post->is_published)
    <button type="submit" form="post-form" name="action" value="publish"
            class="inline-flex items-center justify-center px-4 py-2.5 bg-black border border-black rounded-lg font-medium text-sm text-white hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 btn-hover-effect">
        <i class="fas fa-paper-plane mr-2 text-xs"></i>
        <span>Yayınla</span>
    </button>
    @endif
</div>
@endsection

@section('content')
<form id="post-form" method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <!-- Yazı Bilgileri Kartı -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                Yazı Bilgileri
            </h3>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex items-center text-gray-900 mb-2">
                        <i class="fas fa-calendar-plus mr-2 text-gray-600"></i>
                        <span class="font-medium text-sm">Oluşturma Tarihi</span>
                    </div>
                    <p class="text-sm text-gray-700">{{ date_tr($post->created_at, 'd F Y H:i') }}</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex items-center text-gray-900 mb-2">
                        <i class="fas fa-edit mr-2 text-gray-600"></i>
                        <span class="font-medium text-sm">Son Güncelleme</span>
                    </div>
                    <p class="text-sm text-gray-700">{{ date_tr($post->updated_at, 'd F Y H:i') }}</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex items-center text-gray-900 mb-2">
                        <i class="fas fa-eye mr-2 text-gray-600"></i>
                        <span class="font-medium text-sm">Görüntülenme</span>
                    </div>
                    <p class="text-sm text-gray-700">{{ number_format($post->view_count ?? 0) }}</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex items-center text-gray-900 mb-2">
                        <i class="fas fa-flag mr-2 text-gray-600"></i>
                        <span class="font-medium text-sm">Durum</span>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md {{ $post->is_published ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-yellow-100 text-yellow-800 border border-yellow-200' }}">
                            {{ $post->is_published ? 'Yayınlanmış' : 'Taslak' }}
                        </span>
                        @if($post->is_featured)
                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-md bg-blue-100 text-blue-800 border border-blue-200">
                            <i class="fas fa-star mr-1"></i>Öne Çıkan
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ana İçerik -->
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
        <!-- Sol Alan - İçerik -->
        <div class="xl:col-span-3 space-y-6">
            <!-- Dil Sekmeleri -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="border-b border-gray-200 bg-gray-50">
                    <nav class="flex space-x-1 p-1" role="tablist">
                        <button type="button"
                                class="language-tab flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 bg-white text-black shadow-sm border border-gray-200"
                                data-tab="tr" role="tab" aria-selected="true">
                            <img src="https://flagcdn.com/w20/tr.png" alt="TR" class="w-4 h-3 mr-2 rounded-sm">
                            <span>Türkçe</span>
                            <span class="ml-1 text-gray-500 text-xs">(En az biri zorunlu)</span>
                        </button>
                        <button type="button"
                                class="language-tab flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 text-gray-600 hover:text-gray-900 hover:bg-gray-100"
                                data-tab="en" role="tab" aria-selected="false">
                            <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="w-4 h-3 mr-2 rounded-sm">
                            <span>English</span>
                            <span class="ml-1 text-gray-500 text-xs">(At least one required)</span>
                        </button>
                    </nav>
                </div>

                <!-- Türkçe İçerik -->
                <div id="tr-content" class="language-content p-6 space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Yazı Başlığı TR -->
                        <div class="form-group">
                            <label for="title_tr" class="block text-sm font-semibold text-gray-900 mb-2">
                                Yazı Başlığı <span class="text-gray-500 text-xs">(En az bir dilde zorunlu)</span>
                            </label>
                            <input type="text"
                                   id="title_tr"
                                   name="title_tr"
                                   value="{{ old('title_tr', $post->getTranslation('title', 'tr')) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500"
                                   placeholder="Yazı başlığını giriniz...">
                            @error('title_tr')
                                <div class="mt-2 flex items-center text-sm text-red-600">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <!-- URL Slug TR -->
                        <div class="form-group">
                            <label for="slug_tr" class="block text-sm font-semibold text-gray-900 mb-2">
                                URL Slug
                                <span class="text-gray-500 font-normal text-xs ml-1">(Otomatik oluşturulur)</span>
                            </label>
                            <div class="flex rounded-lg border border-gray-300 shadow-sm overflow-hidden">
                                <input type="text"
                                       id="slug_tr"
                                       name="slug_tr"
                                       value="{{ old('slug_tr', $post->getTranslation('slug', 'tr')) }}"
                                       class="flex-1 px-4 py-3 border-0 focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500"
                                       placeholder="url-slug">
                                <button type="button"
                                        id="generate-slug-tr"
                                        class="px-4 py-3 bg-gray-100 text-gray-700 hover:bg-gray-200 focus:bg-gray-200 transition-all duration-200 border-l border-gray-300"
                                        title="Slug oluştur">
                                    <i class="fas fa-sync-alt text-sm"></i>
                                </button>
                            </div>
                            @error('slug_tr')
                                <div class="mt-2 flex items-center text-sm text-red-600">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Özet TR -->
                    <div class="form-group">
                        <label for="excerpt_tr" class="block text-sm font-semibold text-gray-900 mb-2">
                            Yazı Özeti
                        </label>
                        <textarea id="excerpt_tr"
                                  name="excerpt_tr"
                                  rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500 resize-none"
                                  placeholder="Yazı özetini giriniz...">{{ old('excerpt_tr', $post->getTranslation('excerpt', 'tr')) }}</textarea>
                        @error('excerpt_tr')
                            <div class="mt-2 flex items-center text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- İçerik TR -->
                    <div class="form-group">
                        <label for="content_tr" class="block text-sm font-semibold text-gray-900 mb-2">
                            Yazı İçeriği <span class="text-gray-500 text-xs">(En az bir dilde zorunlu)</span>
                        </label>
                        <div class="border border-gray-300 rounded-lg shadow-sm overflow-hidden">
                            <textarea id="content_tr"
                                      name="content_tr"
                                      class="w-full px-4 py-3 border-0 focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500"
                                      rows="12">{{ old('content_tr', $post->getTranslation('content', 'tr')) }}</textarea>
                        </div>
                        @error('content_tr')
                            <div class="mt-2 flex items-center text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- SEO Ayarları TR -->
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <h4 class="text-sm font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-search mr-2 text-gray-600"></i>
                            SEO Ayarları (Türkçe)
                        </h4>

                        <div class="space-y-4">
                            <!-- Meta Title -->
                            <div class="form-group">
                                <label for="meta_title_tr" class="block text-sm font-medium text-gray-700 mb-2">
                                    Meta Başlık
                                </label>
                                <input type="text"
                                       id="meta_title_tr"
                                       name="meta_title_tr"
                                       value="{{ old('meta_title_tr', $post->getTranslation('meta_title', 'tr')) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500 text-sm"
                                       placeholder="SEO başlığı...">
                            </div>

                            <!-- Meta Description -->
                            <div class="form-group">
                                <label for="meta_description_tr" class="block text-sm font-medium text-gray-700 mb-2">
                                    Meta Açıklama
                                </label>
                                <textarea id="meta_description_tr"
                                          name="meta_description_tr"
                                          rows="2"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500 resize-none text-sm"
                                          placeholder="SEO açıklaması...">{{ old('meta_description_tr', $post->getTranslation('meta_description', 'tr')) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- İngilizce İçerik -->
                <div id="en-content" class="language-content hidden p-6 space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Yazı Başlığı EN -->
                        <div class="form-group">
                            <label for="title_en" class="block text-sm font-semibold text-gray-900 mb-2">
                                Post Title <span class="text-gray-500 text-xs">(Required in at least one language)</span>
                            </label>
                            <input type="text"
                                   id="title_en"
                                   name="title_en"
                                   value="{{ old('title_en', $post->getTranslation('title', 'en')) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500"
                                   placeholder="Enter post title...">
                            @error('title_en')
                                <div class="mt-2 flex items-center text-sm text-red-600">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <!-- URL Slug EN -->
                        <div class="form-group">
                            <label for="slug_en" class="block text-sm font-semibold text-gray-900 mb-2">
                                URL Slug
                                <span class="text-gray-500 font-normal text-xs ml-1">(Auto-generated)</span>
                            </label>
                            <div class="flex rounded-lg border border-gray-300 shadow-sm overflow-hidden">
                                <input type="text"
                                       id="slug_en"
                                       name="slug_en"
                                       value="{{ old('slug_en', $post->getTranslation('slug', 'en')) }}"
                                       class="flex-1 px-4 py-3 border-0 focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500"
                                       placeholder="url-slug">
                                <button type="button"
                                        id="generate-slug-en"
                                        class="px-4 py-3 bg-gray-100 text-gray-700 hover:bg-gray-200 focus:bg-gray-200 transition-all duration-200 border-l border-gray-300"
                                        title="Generate slug">
                                    <i class="fas fa-sync-alt text-sm"></i>
                                </button>
                            </div>
                            @error('slug_en')
                                <div class="mt-2 flex items-center text-sm text-red-600">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Özet EN -->
                    <div class="form-group">
                        <label for="excerpt_en" class="block text-sm font-semibold text-gray-900 mb-2">
                            Post Excerpt
                        </label>
                        <textarea id="excerpt_en"
                                  name="excerpt_en"
                                  rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500 resize-none"
                                  placeholder="Enter post excerpt...">{{ old('excerpt_en', $post->getTranslation('excerpt', 'en')) }}</textarea>
                        @error('excerpt_en')
                            <div class="mt-2 flex items-center text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- İçerik EN -->
                    <div class="form-group">
                        <label for="content_en" class="block text-sm font-semibold text-gray-900 mb-2">
                            Post Content <span class="text-gray-500 text-xs">(Required in at least one language)</span>
                        </label>
                        <div class="border border-gray-300 rounded-lg shadow-sm overflow-hidden">
                            <textarea id="content_en"
                                      name="content_en"
                                      class="w-full px-4 py-3 border-0 focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500"
                                      rows="12">{{ old('content_en', $post->getTranslation('content', 'en')) }}</textarea>
                        </div>
                        @error('content_en')
                            <div class="mt-2 flex items-center text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- SEO Ayarları EN -->
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <h4 class="text-sm font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-search mr-2 text-gray-600"></i>
                            SEO Settings (English)
                        </h4>

                        <div class="space-y-4">
                            <!-- Meta Title -->
                            <div class="form-group">
                                <label for="meta_title_en" class="block text-sm font-medium text-gray-700 mb-2">
                                    Meta Title
                                </label>
                                <input type="text"
                                       id="meta_title_en"
                                       name="meta_title_en"
                                       value="{{ old('meta_title_en', $post->getTranslation('meta_title', 'en')) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500 text-sm"
                                       placeholder="SEO title...">
                            </div>

                            <!-- Meta Description -->
                            <div class="form-group">
                                <label for="meta_description_en" class="block text-sm font-medium text-gray-700 mb-2">
                                    Meta Description
                                </label>
                                <textarea id="meta_description_en"
                                          name="meta_description_en"
                                          rows="2"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500 resize-none text-sm"
                                          placeholder="SEO description...">{{ old('meta_description_en', $post->getTranslation('meta_description', 'en')) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sağ Alan - Sidebar -->
        <div class="xl:col-span-1 space-y-6">
            <!-- Yayınlama Ayarları -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-paper-plane mr-2 text-gray-600"></i>
                        Yayınlama
                    </h3>
                </div>

                <div class="p-4 space-y-4">
                    <!-- Durum -->
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="flex items-center space-x-2">
                            <div class="flex-shrink-0">
                                <i class="fas fa-toggle-on text-lg text-gray-600"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Yayınla</h4>
                                <p class="text-xs text-gray-500">Yazıyı sitede göster</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox"
                                   name="is_published"
                                   value="1"
                                   {{ old('is_published', $post->is_published) ? 'checked' : '' }}
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-gray-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-black"></div>
                        </label>
                    </div>

                    <!-- Öne Çıkan -->
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="flex items-center space-x-2">
                            <div class="flex-shrink-0">
                                <i class="fas fa-star text-lg text-gray-600"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">Öne Çıkan</h4>
                                <p class="text-xs text-gray-500">Anasayfada öne çıkar</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox"
                                   name="is_featured"
                                   value="1"
                                   {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-gray-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-black"></div>
                        </label>
                    </div>

                    <!-- Yayınlanma Tarihi -->
                    <div class="form-group">
                        <label for="published_at" class="block text-sm font-medium text-gray-700 mb-2">
                            Yayınlanma Tarihi
                        </label>
                        <input type="datetime-local"
                               id="published_at"
                               name="published_at"
                               value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 text-sm">
                    </div>
                </div>
            </div>

            <!-- Kategori -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-folder mr-2 text-gray-600"></i>
                        Kategori
                    </h3>
                </div>

                <div class="p-4">
                    <div class="form-group">
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Yazı Kategorisi <span class="text-red-500">*</span>
                        </label>
                        <select id="category_id"
                                name="category_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 text-sm"
                                required>
                            <option value="">Kategori seçiniz...</option>
                            @foreach($categories ?? [] as $category)
                                @php
                                    $categoryName = $category->getTranslation('name', app()->getLocale());
                                    $availableLanguages = $category->getAvailableLanguages();
                                    $languageInfo = '';

                                    if (count($availableLanguages) === 1) {
                                        $languageInfo = ' (' . strtoupper(implode(', ', $availableLanguages)) . ')';
                                    }
                                @endphp
                                <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $categoryName }}{{ $languageInfo }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="mt-2 flex items-center text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Görsel -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-image mr-2 text-gray-600"></i>
                        Öne Çıkan Görsel
                    </h3>
                </div>

                <div class="p-4">
                    <div class="form-group">
                        <!-- Mevcut Görsel -->
                        @if($post->featured_image)
                        <div id="current-image" class="mb-4">
                            <div class="relative">
                                <img src="{{ get_image($post->featured_image) }}"
                                     alt="Mevcut görsel"
                                     class="w-full h-32 object-cover rounded-lg shadow-sm border border-gray-200">
                                <button type="button"
                                        id="remove-current-image"
                                        class="absolute top-2 right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-colors duration-200">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Mevcut görsel</p>
                            <input type="hidden" name="remove_image" value="0" id="remove_image_input">
                        </div>
                        @endif

                        <!-- Yeni Görsel Upload -->
                        <div class="mt-1 flex justify-center rounded-lg border-2 border-dashed border-gray-300 px-4 py-6 hover:border-gray-400 transition-colors duration-200">
                            <div class="text-center">
                                <!-- Görsel Önizleme -->
                                <div id="image-preview" class="hidden mb-4">
                                    <img id="preview-image" class="mx-auto h-24 w-24 object-cover rounded-lg shadow-md border border-gray-200" src="" alt="Preview">
                                    <button type="button" id="remove-image" class="mt-2 text-sm text-red-600 hover:text-red-800 font-medium">
                                        <i class="fas fa-trash mr-1"></i>Kaldır
                                    </button>
                                </div>

                                <!-- Upload Placeholder -->
                                <div id="upload-placeholder" class="space-y-2">
                                    <div class="mx-auto h-12 w-12 text-gray-400">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-full h-full">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div class="space-y-1">
                                        <label for="featured_image" class="relative cursor-pointer rounded-md font-medium text-black hover:text-gray-800 focus-within:outline-none focus-within:ring-2 focus-within:ring-black focus-within:ring-offset-2 transition-colors duration-200">
                                            <span class="text-sm">Dosya yükle</span>
                                            <input id="featured_image" name="featured_image" type="file" class="sr-only" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                                        </label>
                                        <p class="text-xs text-gray-500">PNG, JPG, GIF - Max 2MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @error('featured_image')
                            <div class="mt-2 flex items-center text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Alt Butonları (Mobil için) -->
            <div class="block xl:hidden">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-4 space-y-3">
                        <button type="submit" name="action" value="save"
                                class="w-full inline-flex items-center justify-center px-4 py-3 bg-gray-700 border border-gray-700 rounded-lg font-medium text-sm text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                            <i class="fas fa-save mr-2 text-xs"></i>
                            <span>Güncelle</span>
                        </button>
                        @if(!$post->is_published)
                        <button type="submit" name="action" value="publish"
                                class="w-full inline-flex items-center justify-center px-4 py-3 bg-black border border-black rounded-lg font-medium text-sm text-white hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                            <i class="fas fa-paper-plane mr-2 text-xs"></i>
                            <span>Yayınla</span>
                        </button>
                        @endif
                        <a href="{{ route('admin.posts.index') }}"
                           class="w-full inline-flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg font-medium text-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition-all duration-200">
                            <i class="fas fa-arrow-left mr-2 text-xs"></i>
                            <span>Geri Dön</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Dil sekmeleri yönetimi
    $('.language-tab').on('click', function() {
        const tab = $(this).data('tab');
        const $this = $(this);

        // Tüm sekmeleri pasif yap
        $('.language-tab').removeClass('bg-white text-black shadow-sm border-gray-200')
                          .addClass('text-gray-600 hover:text-gray-900 hover:bg-gray-100');

        // Aktif sekmeyi vurgula
        $this.removeClass('text-gray-600 hover:text-gray-900 hover:bg-gray-100')
             .addClass('bg-white text-black shadow-sm border-gray-200');

        // İçerikleri gizle/göster
        $('.language-content').addClass('hidden');
        $(`#${tab}-content`).removeClass('hidden');

        // Aria attributes güncelle
        $('.language-tab').attr('aria-selected', 'false');
        $this.attr('aria-selected', 'true');
    });

    // Slug oluşturma fonksiyonu - Türkçe karakter desteği
    function generateSlug(text) {
        const turkishMap = {
            'ç': 'c', 'ğ': 'g', 'ı': 'i', 'ö': 'o', 'ş': 's', 'ü': 'u',
            'Ç': 'c', 'Ğ': 'g', 'İ': 'i', 'Ö': 'o', 'Ş': 's', 'Ü': 'u'
        };

        return text
            .split('').map(char => turkishMap[char] || char).join('')
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    // Türkçe slug otomatik oluşturma
    let trSlugTimeout;
    $('#title_tr').on('input', function() {
        clearTimeout(trSlugTimeout);
        trSlugTimeout = setTimeout(() => {
            const slug = generateSlug($(this).val());
            $('#slug_tr').val(slug);

            // Slug oluşturulduğunda görsel feedback
            if (slug) {
                $('#generate-slug-tr').removeClass('text-gray-700').addClass('text-green-600');
                setTimeout(() => {
                    $('#generate-slug-tr').removeClass('text-green-600').addClass('text-gray-700');
                }, 1000);
            }
        }, 500);
    });

    // İngilizce slug otomatik oluşturma
    let enSlugTimeout;
    $('#title_en').on('input', function() {
        clearTimeout(enSlugTimeout);
        enSlugTimeout = setTimeout(() => {
            const slug = generateSlug($(this).val());
            $('#slug_en').val(slug);

            // Slug oluşturulduğunda görsel feedback
            if (slug) {
                $('#generate-slug-en').removeClass('text-gray-700').addClass('text-green-600');
                setTimeout(() => {
                    $('#generate-slug-en').removeClass('text-green-600').addClass('text-gray-700');
                }, 1000);
            }
        }, 500);
    });

    // Manuel slug oluşturma butonları
    $('#generate-slug-tr').on('click', function() {
        const $button = $(this);
        const slug = generateSlug($('#title_tr').val());

        if (slug) {
            $('#slug_tr').val(slug);
            $button.html('<i class="fas fa-check text-sm"></i>');
            setTimeout(() => {
                $button.html('<i class="fas fa-sync-alt text-sm"></i>');
            }, 1500);
        }
    });

    $('#generate-slug-en').on('click', function() {
        const $button = $(this);
        const slug = generateSlug($('#title_en').val());

        if (slug) {
            $('#slug_en').val(slug);
            $button.html('<i class="fas fa-check text-sm"></i>');
            setTimeout(() => {
                $button.html('<i class="fas fa-sync-alt text-sm"></i>');
            }, 1500);
        }
    });

    // Dosya upload yönetimi
    const $imageInput = $('#featured_image');
    const $previewContainer = $('#image-preview');
    const $previewImage = $('#preview-image');
    const $uploadPlaceholder = $('#upload-placeholder');
    const $removeButton = $('#remove-image');
    const $currentImage = $('#current-image');
    const $removeCurrentButton = $('#remove-current-image');

    // Yeni dosya seçimi
    $imageInput.on('change', function() {
        const file = this.files[0];

        if (file) {
            // Dosya boyutu kontrolü (2MB)
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    title: 'Dosya Çok Büyük!',
                    text: 'Lütfen 2MB\'dan küçük bir dosya seçin.',
                    icon: 'error',
                    confirmButtonColor: '#000000'
                });
                this.value = '';
                return;
            }

            // Dosya tipi kontrolü
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                Swal.fire({
                    title: 'Geçersiz Dosya Tipi!',
                    text: 'Lütfen PNG, JPG, GIF veya WebP formatında bir dosya seçin.',
                    icon: 'error',
                    confirmButtonColor: '#000000'
                });
                this.value = '';
                return;
            }

            // Önizleme göster
            const reader = new FileReader();
            reader.onload = function(e) {
                $previewImage.attr('src', e.target.result);
                $uploadPlaceholder.addClass('hidden');
                $previewContainer.removeClass('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    // Yeni görsel kaldırma
    $removeButton.on('click', function() {
        $imageInput.val('');
        $previewContainer.addClass('hidden');
        $uploadPlaceholder.removeClass('hidden');
    });

    // Mevcut görsel kaldırma
    $removeCurrentButton.on('click', function() {
        $currentImage.addClass('hidden');
        $('#remove_image_input').val('1');
    });

    // Drag & Drop desteği
    const $dropZone = $('.border-dashed').parent();

    $dropZone.on('dragover dragenter', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).find('.border-dashed').addClass('border-black bg-gray-50');
    });

    $dropZone.on('dragleave dragend', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).find('.border-dashed').removeClass('border-black bg-gray-50');
    });

    $dropZone.on('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).find('.border-dashed').removeClass('border-black bg-gray-50');

        const files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            $imageInput[0].files = files;
            $imageInput.trigger('change');
        }
    });

    // Form validasyonu
    $('#post-form').on('submit', function(e) {
        const titletr = $('#title_tr').val().trim();
        const contenttr = $('#content_tr').val().trim();
        const titleen = $('#title_en').val().trim();
        const contenten = $('#content_en').val().trim();

        // En az bir dilde başlık ve içerik kontrolü
        const hasValidTr = titletr && contenttr;
        const hasValidEn = titleen && contenten;

        if (!hasValidTr && !hasValidEn) {
            e.preventDefault();

            let errorMessage = 'En az bir dilde başlık ve içerik gereklidir.';

            // İlk eksik sekmeye geç
            if (!hasValidTr && (!titleen && !contenten)) {
                $('.language-tab[data-tab="tr"]').click();
                setTimeout(() => {
                    if (!titletr) {
                        $('#title_tr').focus().addClass('border-red-500');
                    } else {
                        $('#content_tr').focus().addClass('border-red-500');
                    }
                }, 100);
            } else if (!hasValidEn && (!titletr && !contenttr)) {
                $('.language-tab[data-tab="en"]').click();
                setTimeout(() => {
                    if (!titleen) {
                        $('#title_en').focus().addClass('border-red-500');
                    } else {
                        $('#content_en').focus().addClass('border-red-500');
                    }
                }, 100);
            }

            Swal.fire({
                title: 'Eksik Bilgi!',
                text: errorMessage,
                icon: 'warning',
                confirmButtonColor: '#000000'
            });

            return false;
        }

        // Loading göster
        showPageLoading();
    });

    // Input focus/blur olayları
    $('input, textarea').on('focus', function() {
        $(this).removeClass('border-red-500');
    });

    // Karakter sayacı
    $('textarea').each(function() {
        const $textarea = $(this);
        const maxLength = $textarea.attr('id').includes('meta') ? 160 : 500;
        const $counter = $('<div class="text-xs text-gray-500 mt-1 text-right"></div>');

        $textarea.after($counter);

        function updateCounter() {
            const length = $textarea.val().length;
            $counter.text(`${length}/${maxLength} karakter`);

            if (length > maxLength * 0.9) {
                $counter.addClass('text-amber-600').removeClass('text-gray-500');
            } else {
                $counter.addClass('text-gray-500').removeClass('text-amber-600');
            }
        }

        updateCounter();
        $textarea.on('input', updateCounter);
    });

    // Otomatik kaydet (taslak)
    let autoSaveTimeout;
    const autoSaveData = () => {
        clearTimeout(autoSaveTimeout);
        autoSaveTimeout = setTimeout(() => {
            const formData = {
                title_tr: $('#title_tr').val(),
                title_en: $('#title_en').val(),
                content_tr: $('#content_tr').val(),
                content_en: $('#content_en').val(),
                excerpt_tr: $('#excerpt_tr').val(),
                excerpt_en: $('#excerpt_en').val(),
            };

            localStorage.setItem(`post_draft_${window.location.pathname}`, JSON.stringify(formData));

            // Görsel feedback
            const $saveIndicator = $('<div class="fixed top-4 right-4 bg-green-100 text-green-800 px-3 py-2 rounded-lg text-sm font-medium border border-green-200 shadow-sm z-50">Taslak kaydedildi</div>');
            $('body').append($saveIndicator);

            setTimeout(() => {
                $saveIndicator.fadeOut(300, function() {
                    $(this).remove();
                });
            }, 2000);
        }, 3000);
    };

    // Form değişikliklerini izle
    $('input[type="text"], textarea').on('input', autoSaveData);

    // Form gönderildiğinde taslağı temizle
    $('#post-form').on('submit', function() {
        localStorage.removeItem(`post_draft_${window.location.pathname}`);
    });

    // TinyMCE veya başka bir editör varsa burada başlat
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: '#content_tr, #content_en',
            height: 300,
            plugins: 'link image code lists',
            toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code',
            menubar: false,
            setup: function(editor) {
                editor.on('change', function() {
                    autoSaveData();
                });
            }
        });
    }
});

// Page loading fonksiyonu
function showPageLoading() {
    const $loading = $(`
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-black"></div>
                <span class="text-gray-900 font-medium">Güncelleniyor...</span>
            </div>
        </div>
    `);
    $('body').append($loading);
}
</script>
@endpush
