@extends('admin.layouts.app')

@section('title', 'Kategori Düzenle')
@section('page-title', 'Kategori Düzenle')
@section('page-description', 'Mevcut kategori bilgilerini düzenleyin ve güncelleyin.')

@section('page-actions')
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
    <a href="{{ route('admin.categories.index') }}"
       class="inline-flex items-center justify-center px-4 py-2.5 border border-gray-300 rounded-lg font-medium text-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition-all duration-200 btn-hover-effect">
        <i class="fas fa-arrow-left mr-2 text-xs"></i>
        <span>Geri Dön</span>
    </a>
    <button type="submit" form="category-edit-form"
            class="inline-flex items-center justify-center px-4 py-2.5 bg-black border border-black rounded-lg font-medium text-sm text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 btn-hover-effect">
        <i class="fas fa-save mr-2 text-xs"></i>
        <span>Değişiklikleri Kaydet</span>
    </button>
</div>
@endsection

@section('content')
<form id="category-edit-form" method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <!-- Kategori Bilgi Kartı -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200 overflow-hidden">
        <div class="p-6">
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-info-circle text-blue-600 text-lg"></i>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-lg font-semibold text-blue-900 mb-2">Kategori Bilgileri</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                        <div class="bg-white rounded-lg p-3 border border-blue-100">
                            <div class="text-blue-600 font-medium mb-1">Oluşturulma</div>
                            <div class="text-gray-900 font-mono">{{ $category->created_at->format('d.m.Y H:i') }}</div>
                        </div>
                        <div class="bg-white rounded-lg p-3 border border-blue-100">
                            <div class="text-blue-600 font-medium mb-1">Son Güncelleme</div>
                            <div class="text-gray-900 font-mono">{{ $category->updated_at->format('d.m.Y H:i') }}</div>
                        </div>
                        <div class="bg-white rounded-lg p-3 border border-blue-100">
                            <div class="text-blue-600 font-medium mb-1">Yazı Sayısı</div>
                            <div class="text-gray-900 font-bold text-lg">{{ $category->posts()->where('is_published', true)->count() }}</div>
                        </div>
                        <div class="bg-white rounded-lg p-3 border border-blue-100">
                            <div class="text-blue-600 font-medium mb-1">Durum</div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                <i class="fas fa-{{ $category->is_active ? 'check-circle' : 'times-circle' }} mr-1"></i>
                                {{ $category->is_active ? 'Aktif' : 'Pasif' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dil Sekmeleri -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 bg-gray-50">
            <nav class="flex space-x-1 p-1" role="tablist">
                <button type="button"
                        class="language-tab flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 bg-white text-black shadow-sm border border-gray-200"
                        data-tab="tr" role="tab" aria-selected="true">
                    <img src="https://flagcdn.com/w20/tr.png" alt="TR" class="w-4 h-3 mr-2 rounded-sm">
                    <span>Türkçe</span>
                    <span class="ml-1 text-red-500">*</span>
                </button>
                <button type="button"
                        class="language-tab flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 text-gray-600 hover:text-gray-900 hover:bg-gray-100"
                        data-tab="en" role="tab" aria-selected="false">
                    <img src="https://flagcdn.com/w20/gb.png" alt="EN" class="w-4 h-3 mr-2 rounded-sm">
                    <span>English</span>
                </button>
            </nav>
        </div>

        <!-- Türkçe İçerik -->
        <div id="tr-content" class="language-content p-6 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Kategori Adı TR -->
                <div class="form-group">
                    <label for="name_tr" class="block text-sm font-semibold text-gray-900 mb-2">
                        Kategori Adı <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="name_tr"
                           name="name_tr"
                           value="{{ old('name_tr', $category->name_tr) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500"
                           placeholder="Kategori adını giriniz..."
                           required>
                    @error('name_tr')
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
                        <span class="text-gray-500 font-normal text-xs ml-1">(Manuel düzenlenebilir)</span>
                    </label>
                    <div class="flex rounded-lg border border-gray-300 shadow-sm overflow-hidden">
                        <input type="text"
                               id="slug_tr"
                               name="slug_tr"
                               value="{{ old('slug_tr', $category->slug_tr) }}"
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

            <!-- Açıklama TR -->
            <div class="form-group">
                <label for="description_tr" class="block text-sm font-semibold text-gray-900 mb-2">
                    Kategori Açıklaması
                </label>
                <textarea id="description_tr"
                          name="description_tr"
                          rows="4"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500 resize-none"
                          placeholder="Kategori hakkında açıklayıcı bilgi giriniz...">{{ old('description_tr', $category->description_tr) }}</textarea>
                @error('description_tr')
                    <div class="mt-2 flex items-center text-sm text-red-600">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>
        </div>

        <!-- İngilizce İçerik -->
        <div id="en-content" class="language-content hidden p-6 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Kategori Adı EN -->
                <div class="form-group">
                    <label for="name_en" class="block text-sm font-semibold text-gray-900 mb-2">
                        Category Name
                    </label>
                    <input type="text"
                           id="name_en"
                           name="name_en"
                           value="{{ old('name_en', $category->name_en) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500"
                           placeholder="Enter category name...">
                    @error('name_en')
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
                        <span class="text-gray-500 font-normal text-xs ml-1">(Manually editable)</span>
                    </label>
                    <div class="flex rounded-lg border border-gray-300 shadow-sm overflow-hidden">
                        <input type="text"
                               id="slug_en"
                               name="slug_en"
                               value="{{ old('slug_en', $category->slug_en) }}"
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

            <!-- Açıklama EN -->
            <div class="form-group">
                <label for="description_en" class="block text-sm font-semibold text-gray-900 mb-2">
                    Category Description
                </label>
                <textarea id="description_en"
                          name="description_en"
                          rows="4"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-black focus:border-black transition-all duration-200 text-gray-900 placeholder-gray-500 resize-none"
                          placeholder="Enter descriptive information about the category...">{{ old('description_en', $category->description_en) }}</textarea>
                @error('description_en')
                    <div class="mt-2 flex items-center text-sm text-red-600">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>
        </div>
    </div>    <!-- Genel Ayarlar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-cog mr-2 text-gray-600"></i>
                Genel Ayarlar
            </h3>
        </div>

        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Görsel Upload -->
                <div class="form-group">
                    <label class="block text-sm font-semibold text-gray-900 mb-3">
                        Kategori Görseli
                        <span class="text-gray-500 font-normal text-xs ml-1">(Opsiyonel)</span>
                    </label>

                    <!-- Mevcut Görsel -->
                    @if($category->image)
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('storage/' . $category->image) }}"
                                 alt="{{ $category->getName() }}"
                                 class="h-20 w-20 object-cover rounded-lg shadow-md border border-gray-200">
                            <div class="flex-1">
                                <h4 class="text-sm font-medium text-gray-900 mb-1">Mevcut Görsel</h4>
                                <p class="text-xs text-gray-500">Yeni bir görsel yüklerseniz mevcut görsel değiştirilecektir.</p>
                                <button type="button"
                                        id="remove-current-image"
                                        class="mt-2 text-xs text-red-600 hover:text-red-800 font-medium">
                                    <i class="fas fa-trash mr-1"></i>Mevcut görseli kaldır
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mt-1 flex justify-center rounded-xl border-2 border-dashed border-gray-300 px-6 py-8 hover:border-gray-400 transition-colors duration-200">
                        <div class="text-center">
                            <!-- Görsel Önizleme -->
                            <div id="image-preview" class="hidden mb-4">
                                <img id="preview-image" class="mx-auto h-32 w-32 object-cover rounded-lg shadow-md border border-gray-200" src="" alt="Preview">
                                <button type="button" id="remove-image" class="mt-2 text-sm text-red-600 hover:text-red-800 font-medium">
                                    <i class="fas fa-trash mr-1"></i>Kaldır
                                </button>
                            </div>

                            <!-- Upload Placeholder -->
                            <div id="upload-placeholder" class="space-y-3">
                                <div class="mx-auto h-16 w-16 text-gray-400">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-full h-full">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <label for="image" class="relative cursor-pointer rounded-md font-semibold text-black hover:text-gray-800 focus-within:outline-none focus-within:ring-2 focus-within:ring-black focus-within:ring-offset-2 transition-colors duration-200">
                                        <span class="text-sm">{{ $category->image ? 'Yeni dosya yüklemek için tıklayın' : 'Dosya yüklemek için tıklayın' }}</span>
                                        <input id="image" name="image" type="file" class="sr-only" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                                    </label>
                                    <p class="text-xs text-gray-500">veya dosyayı sürükleyip bırakın</p>
                                </div>
                                <p class="text-xs text-gray-400">PNG, JPG, GIF, WebP - Maximum 2MB</p>
                            </div>
                        </div>
                    </div>
                    @error('image')
                        <div class="mt-2 flex items-center text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Durum ve Ayarlar -->
                <div class="form-group">
                    <label class="block text-sm font-semibold text-gray-900 mb-3">
                        Kategori Durumu ve Ayarlar
                    </label>

                    <div class="space-y-4">
                        <!-- Aktiflik Durumu -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-toggle-on text-lg text-gray-600"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Kategori Aktif</h4>
                                    <p class="text-xs text-gray-500">Bu kategori sitede görünür olacak</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-gray-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-black"></div>
                            </label>
                        </div>

                        <!-- İstatistik Bilgileri -->
                        <div class="p-4 bg-amber-50 rounded-lg border border-amber-200">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-chart-bar text-amber-600"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-amber-900">İstatistikler</h4>
                                    <div class="text-xs text-amber-700 mt-1 space-y-1">
                                        <p>• Toplam {{ $category->posts()->count() }} yazı bu kategoride</p>
                                        <p>• {{ $category->posts()->where('is_published', true)->count() }} yazı yayınlanmış durumda</p>
                                        <p>• Son yazı: {{ $category->posts()->latest()->first()?->created_at?->diffForHumans() ?? 'Henüz yazı yok' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Uyarı Bilgisi -->
                        @if($category->posts()->count() > 0)
                        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-blue-900">Bilgi</h4>
                                    <p class="text-xs text-blue-700 mt-1">Bu kategoride yazılar bulunmaktadır. Kategoriyi pasif hale getirirseniz, mevcut yazılar etkilenmeyecektir.</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Form Alt Butonları (Mobil için) -->
            <div class="block sm:hidden pt-6 border-t border-gray-200">
                <div class="flex flex-col space-y-3">
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center px-4 py-3 bg-black border border-black rounded-lg font-medium text-sm text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                        <i class="fas fa-save mr-2 text-xs"></i>
                        <span>Değişiklikleri Kaydet</span>
                    </button>
                    <a href="{{ route('admin.categories.index') }}"
                       class="w-full inline-flex items-center justify-center px-4 py-3 border border-gray-300 rounded-lg font-medium text-sm text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition-all duration-200">
                        <i class="fas fa-arrow-left mr-2 text-xs"></i>
                        <span>Geri Dön</span>
                    </a>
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

    // Türkçe slug manuel oluşturma
    $('#generate-slug-tr').on('click', function() {
        const $button = $(this);
        const slug = generateSlug($('#name_tr').val());

        if (slug) {
            $('#slug_tr').val(slug);

            // Görsel feedback
            $button.html('<i class="fas fa-check text-sm text-green-600"></i>');
            setTimeout(() => {
                $button.html('<i class="fas fa-sync-alt text-sm"></i>');
            }, 1500);
        } else {
            // Hata durumu
            $button.html('<i class="fas fa-exclamation text-sm text-red-600"></i>');
            setTimeout(() => {
                $button.html('<i class="fas fa-sync-alt text-sm"></i>');
            }, 1500);
        }
    });

    // İngilizce slug manuel oluşturma
    $('#generate-slug-en').on('click', function() {
        const $button = $(this);
        const slug = generateSlug($('#name_en').val());

        if (slug) {
            $('#slug_en').val(slug);

            // Görsel feedback
            $button.html('<i class="fas fa-check text-sm text-green-600"></i>');
            setTimeout(() => {
                $button.html('<i class="fas fa-sync-alt text-sm"></i>');
            }, 1500);
        } else {
            // Hata durumu
            $button.html('<i class="fas fa-exclamation text-sm text-red-600"></i>');
            setTimeout(() => {
                $button.html('<i class="fas fa-sync-alt text-sm"></i>');
            }, 1500);
        }
    });

    // Dosya upload yönetimi
    const $imageInput = $('#image');
    const $previewContainer = $('#image-preview');
    const $previewImage = $('#preview-image');
    const $uploadPlaceholder = $('#upload-placeholder');
    const $removeButton = $('#remove-image');
    const $removeCurrent = $('#remove-current-image');

    // Dosya seçimi
    $imageInput.on('change', function() {
        const file = this.files[0];

        if (file) {
            // Dosya boyutu kontrolü (2MB)
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    title: 'Dosya Çok Büyük!',
                    text: 'Lütfen 2MB\'dan küçük bir dosya seçin.',
                    icon: 'error',
                    confirmButtonColor: '#000000',
                    customClass: {
                        confirmButton: 'btn bg-black text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors'
                    }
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
                    confirmButtonColor: '#000000',
                    customClass: {
                        confirmButton: 'btn bg-black text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors'
                    }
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
    $removeCurrent.on('click', function() {
        Swal.fire({
            title: 'Mevcut Görseli Kaldır?',
            text: 'Bu işlem mevcut görseli kalıcı olarak kaldıracaktır.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#000000',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Evet, Kaldır',
            cancelButtonText: 'İptal',
            customClass: {
                confirmButton: 'btn bg-black text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors mr-2',
                cancelButton: 'btn bg-gray-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-600 transition-colors'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                if (!$('input[name="remove_current_image"]').length) {
                    $('<input>').attr({
                        type: 'hidden',
                        name: 'remove_current_image',
                        value: '1'
                    }).appendTo('#category-edit-form');
                }

                // Görsel kartını gizle
                $(this).closest('.bg-gray-50').fadeOut(300);

                // Başarı mesajı
                Swal.fire({
                    title: 'Kaldırıldı!',
                    text: 'Mevcut görsel formu kaydettiğinizde kaldırılacaktır.',
                    icon: 'success',
                    timer: 2000,
                    confirmButtonColor: '#000000',
                    customClass: {
                        confirmButton: 'btn bg-black text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors'
                    }
                });
            }
        });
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
    $('#category-edit-form').on('submit', function(e) {
        const nametr = $('#name_tr').val().trim();

        if (!nametr) {
            e.preventDefault();

            // Türkçe sekmesine geç
            $('.language-tab[data-tab="tr"]').click();

            // Input'a odaklan
            $('#name_tr').focus().addClass('border-red-500');

            Swal.fire({
                title: 'Eksik Bilgi!',
                text: 'Kategori adı (Türkçe) zorunludur.',
                icon: 'warning',
                confirmButtonColor: '#000000',
                customClass: {
                    confirmButton: 'btn bg-black text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors'
                }
            });

            return false;
        }

        // Başarı durumunda loading göster
        showPageLoading();
    });

    // Input focus/blur olayları
    $('input, textarea').on('focus', function() {
        $(this).removeClass('border-red-500');
    });

    // Değişiklik takibi
    let formChanged = false;
    $('input, textarea, select').on('change input', function() {
        formChanged = true;
    });

    // Sayfa terk etme uyarısı
    $(window).on('beforeunload', function(e) {
        if (formChanged) {
            e.preventDefault();
            return 'Kaydedilmemiş değişiklikleriniz var. Sayfadan ayrılmak istediğinizden emin misiniz?';
        }
    });

    // Form gönderildiğinde uyarıyı kaldır
    $('#category-edit-form').on('submit', function() {
        formChanged = false;
    });

    // Karakter sayacı (opsiyonel)
    $('textarea').each(function() {
        const maxLength = 500;
        const $textarea = $(this);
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

    // Otomatik slug güncelleme (sadece boşsa)
    $('#name_tr').on('input', function() {
        const currentSlug = $('#slug_tr').val().trim();
        if (!currentSlug) {
            const slug = generateSlug($(this).val());
            $('#slug_tr').val(slug);
        }
    });

    $('#name_en').on('input', function() {
        const currentSlug = $('#slug_en').val().trim();
        if (!currentSlug) {
            const slug = generateSlug($(this).val());
            $('#slug_en').val(slug);
        }
    });
});
</script>
@endpush
