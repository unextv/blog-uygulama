@extends('admin.layouts.app')

@section('content')
<div class="bg-white rounded-lg border border-gray-300 shadow-sm">
    <!-- Header -->
    <div class="px-4 md:px-6 py-4 border-b border-gray-300 bg-white">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg md:text-xl font-semibold text-gray-900">Kategoriler</h2>
                <p class="text-sm text-gray-700 mt-1">Toplam {{ $categories->total() }} kategori</p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-black border border-black rounded-md font-medium text-sm text-white uppercase tracking-wider hover:bg-gray-800 focus:bg-gray-800 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150 w-full sm:w-auto">
                <i class="fas fa-plus mr-2"></i>
                Yeni Kategori
            </a>
        </div>
    </div>

    <!-- Categories List -->
    @if($categories->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                        <i class="fas fa-sort mr-1"></i>
                    </th>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                        Kategori
                    </th>
                    <th class="hidden md:table-cell px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                        Açıklama
                    </th>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                        Yazı Sayısı
                    </th>
                    <th class="px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                        Durum
                    </th>
                    <th class="hidden lg:table-cell px-4 md:px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">
                        Oluşturma
                    </th>
                    <th class="px-4 md:px-6 py-3 text-right text-xs font-medium text-gray-900 uppercase tracking-wider">
                        İşlemler
                    </th>
                </tr>
            </thead>
            <tbody id="categories-list" class="bg-white divide-y divide-gray-300">
                @foreach($categories as $category)
                <tr data-id="{{ $category->id }}" class="hover:bg-gray-50 transition-colors duration-150">
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center cursor-move text-gray-600 hover:text-gray-900">
                            <i class="fas fa-grip-vertical"></i>
                        </div>
                    </td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            @if($category->image)
                                <img class="h-10 w-10 rounded-lg object-cover mr-3 md:mr-4 border border-gray-300"
                                     src="{{ asset('storage/' . $category->image) }}"
                                     alt="{{ $category->getName() }}">
                            @else
                                <div class="h-10 w-10 rounded-lg bg-gray-200 border border-gray-300 flex items-center justify-center mr-3 md:mr-4">
                                    <i class="fas fa-tag text-gray-600"></i>
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium text-gray-900 truncate">
                                    {{ $category->getName() }}
                                </div>
                                @if($category->name_en && $category->name_tr !== $category->name_en)
                                <div class="text-sm text-gray-700 truncate">
                                    {{ $category->name_en }}
                                </div>
                                @endif
                                <div class="text-xs text-gray-600 truncate">
                                    Slug: {{ $category->getSlug() }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="hidden md:table-cell px-4 md:px-6 py-4">
                        <div class="text-sm text-gray-900">
                            @if($category->getDescription())
                                {{ Str::limit($category->getDescription(), 50) }}
                            @else
                                <span class="text-gray-600 italic">Açıklama yok</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-200 text-gray-900 border border-gray-300">
                                {{ $category->published_posts_count }}
                            </span>
                        </div>
                    </td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap">
                        <label class="inline-flex items-center">
                            <input type="checkbox"
                                   class="toggle-status rounded border-gray-400 text-black shadow-sm focus:border-black focus:ring focus:ring-gray-300 focus:ring-opacity-50"
                                   data-id="{{ $category->id }}"
                                   {{ $category->is_active ? 'checked' : '' }}>
                            <span class="ml-2 text-sm {{ $category->is_active ? 'text-green-700' : 'text-red-700' }}">
                                {{ $category->is_active ? 'Aktif' : 'Pasif' }}
                            </span>
                        </label>
                    </td>
                    <td class="hidden lg:table-cell px-4 md:px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                        <div>{{ $category->created_at->format('d.m.Y') }}</div>
                        <div class="text-xs text-gray-600">{{ $category->created_at->format('H:i') }}</div>
                    </td>
                    <td class="px-4 md:px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="inline-flex items-center px-3 py-2 border border-gray-400 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-900 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                <i class="fas fa-edit mr-1"></i>
                                <span class="hidden sm:inline">Düzenle</span>
                            </a>

                            @if($category->published_posts_count == 0)
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn-delete inline-flex items-center px-3 py-2 border border-red-400 shadow-sm text-sm leading-4 font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                        data-name="{{ $category->getName() }}">
                                    <i class="fas fa-trash mr-1"></i>
                                    <span class="hidden sm:inline">Sil</span>
                                </button>
                            </form>
                            @else
                            <span class="inline-flex items-center px-3 py-2 text-sm text-gray-500" title="Bu kategoriye bağlı yazılar var">
                                <i class="fas fa-lock mr-1"></i>
                                <span class="hidden sm:inline">Sil</span>
                            </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
    <div class="px-4 md:px-6 py-4 border-t border-gray-300 bg-white">
        {{ $categories->links() }}
    </div>
    @endif

    @else
    <!-- Empty State -->
    <div class="text-center py-12 px-4">
        <div class="mx-auto w-24 h-24 bg-gray-200 border border-gray-300 rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-tags text-2xl text-gray-600"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Henüz kategori yok</h3>
        <p class="text-gray-700 mb-6 max-w-md mx-auto">İlk blog kategorinizi oluşturmak için aşağıdaki butona tıklayın.</p>
        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center px-4 py-2 bg-black border border-black rounded-md font-medium text-sm text-white uppercase tracking-wider hover:bg-gray-800 focus:bg-gray-800 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
            <i class="fas fa-plus mr-2"></i>
            İlk Kategorinizi Oluşturun
        </a>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<!-- Sortable.js -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<script>
$(document).ready(function() {
    const categoriesList = document.getElementById('categories-list');
    if (categoriesList) {
        new Sortable(categoriesList, {
            animation: 150,
            handle: '.cursor-move',
            onEnd: function (evt) {
                const categoryIds = Array.from(categoriesList.children).map(row =>
                    row.getAttribute('data-id')
                );

                $.ajax({
                    url: '{{ route("admin.categories.update-order") }}',
                    method: 'POST',
                    data: {
                        categories: categoryIds,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Başarılı!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Hata!',
                            text: 'Sıralama güncellenirken bir hata oluştu.'
                        });
                    }
                });
            }
        });
    }
    $(document).on('change', '.toggle-status', function() {
        const categoryId = $(this).data('id');
        const isChecked = $(this).is(':checked');
        const statusText = $(this).next('span');

        $.ajax({
            url: `/admin/categories/${categoryId}/toggle-status`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    statusText.text(response.is_active ? 'Aktif' : 'Pasif')
                             .removeClass('text-green-600 text-red-600')
                             .addClass(response.is_active ? 'text-green-600' : 'text-red-600');

                    Swal.fire({
                        icon: 'success',
                        title: 'Başarılı!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            },
            error: function() {
                $(this).prop('checked', !isChecked);

                Swal.fire({
                    icon: 'error',
                    title: 'Hata!',
                    text: 'Durum güncellenirken bir hata oluştu.'
                });
            }
        });
    });
});
</script>
@endpush
