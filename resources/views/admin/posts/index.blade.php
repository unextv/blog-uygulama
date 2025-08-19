@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="py-6 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Blog Yazıları</h1>
                    <p class="text-sm text-gray-600 mt-1">Toplam {{ $posts->total() }} yazı</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.posts.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-black border border-black rounded-md text-sm font-medium text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition duration-150 ease-in-out">
                        <i class="fas fa-plus mr-2"></i>
                        Yeni Yazı
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="py-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-file-alt text-blue-600 text-lg"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Toplam Yazı</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $posts->total() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-check-circle text-green-600 text-lg"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Yayınlanmış</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $posts->where('is_published', true)->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-star text-yellow-600 text-lg"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Öne Çıkan</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $posts->where('is_featured', true)->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-edit text-gray-600 text-lg"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Taslak</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $posts->where('is_published', false)->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Posts List -->
        @if($posts->count() > 0)
        <div class="pb-6">
            <!-- Bulk Actions -->
            <div class="bg-white border border-gray-200 rounded-t-lg p-4 border-b shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <label class="inline-flex items-center">
                            <input type="checkbox" id="select-all" class="rounded border-gray-300 text-black focus:ring-black">
                            <span class="ml-2 text-sm text-gray-700">Tümünü Seç</span>
                        </label>
                        <div id="bulk-actions" class="hidden flex items-center space-x-2">
                            <select id="bulk-action-select" class="px-3 py-2 border border-gray-300 rounded-md text-sm">
                                <option value="">Toplu İşlem Seçin</option>
                                <option value="publish">Yayınla</option>
                                <option value="unpublish">Taslak Yap</option>
                                <option value="feature">Öne Çıkar</option>
                                <option value="unfeature">Öne Çıkarmayı Kaldır</option>
                                <option value="delete">Sil</option>
                            </select>
                            <button id="apply-bulk-action" class="px-4 py-2 bg-black text-white rounded-md text-sm hover:bg-gray-800 transition duration-150">
                                Uygula
                            </button>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        {{ $posts->count() }} yazı görüntüleniyor
                    </div>
                </div>
            </div>

            <!-- Posts Grid -->
            <div class="bg-white border border-gray-200 rounded-b-lg shadow-sm">
                <div class="divide-y divide-gray-200">
                    @foreach($posts as $post)
                    <div class="p-6 hover:bg-gray-50 transition-colors duration-150">
                        <div class="flex items-start space-x-4">
                            <!-- Checkbox -->
                            <div class="flex-shrink-0 pt-1">
                                <input type="checkbox" name="selected_posts[]" value="{{ $post->id }}"
                                       class="post-checkbox rounded border-gray-300 text-black focus:ring-black">
                            </div>

                            <!-- Featured Image -->
                            <div class="flex-shrink-0">
                                @if($post->featured_image)
                                    <img class="w-20 h-20 rounded-lg object-cover border border-gray-200"
                                         src="{{ asset('storage/' . $post->featured_image) }}"
                                         alt="{{ $post->getTranslation('title') ?? 'Yazı görseli' }}">
                                @else
                                    <div class="w-20 h-20 rounded-lg bg-gray-100 flex items-center justify-center border border-gray-200">
                                        <i class="fas fa-file-alt text-gray-400 text-xl"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <!-- Title -->
                                        <div class="flex items-center space-x-2 mb-2">
                                            <h3 class="text-lg font-semibold text-gray-900 truncate">
                                                {{ $post->getTranslation('title') ?? 'Başlık yok' }}
                                            </h3>
                                            @if($post->is_featured)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-star mr-1"></i>
                                                    Öne Çıkan
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Excerpt -->
                                        @if($post->getTranslation('excerpt'))
                                        <p class="text-sm text-gray-600 mb-2 line-clamp-2">
                                            {{ Str::limit($post->getTranslation('excerpt'), 120) }}
                                        </p>
                                        @endif

                                        <!-- Meta Info -->
                                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-2">
                                            <!-- Category -->
                                            @if($post->category)
                                            <div class="flex items-center">
                                                @if($post->category->image)
                                                    <img class="w-4 h-4 rounded object-cover mr-1"
                                                         src="{{ asset('storage/' . $post->category->image) }}"
                                                         alt="{{ $post->category->getTranslation('name') }}">
                                                @else
                                                    <i class="fas fa-folder mr-1"></i>
                                                @endif
                                                {{ $post->category->getTranslation('name') }}
                                            </div>
                                            @endif

                                            <!-- Author -->
                                            @if($post->user)
                                            <div class="flex items-center">
                                                <img class="w-4 h-4 rounded-full object-cover mr-1"
                                                     src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name) }}&color=000000&background=f3f4f6&size=16"
                                                     alt="{{ $post->user->name }}">
                                                {{ $post->user->name }}
                                            </div>
                                            @endif

                                            <!-- Date -->
                                            <div class="flex items-center">
                                                <i class="fas fa-clock mr-1"></i>
                                                {{ $post->created_at->format('d.m.Y') }}
                                            </div>

                                            <!-- Languages -->
                                            <div class="flex items-center space-x-1">
                                                @if($post->title_tr)
                                                    <span class="px-1.5 py-0.5 bg-red-100 text-red-700 text-xs rounded font-medium">TR</span>
                                                @endif
                                                @if($post->title_en)
                                                    <span class="px-1.5 py-0.5 bg-blue-100 text-blue-700 text-xs rounded font-medium">EN</span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Tags -->
                                        @if(isset($post->tags) && is_array($post->tags) && count($post->tags) > 0)
                                        <div class="flex flex-wrap gap-1">
                                            @foreach(array_slice($post->tags, 0, 3) as $tag)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ $tag }}
                                                </span>
                                            @endforeach
                                            @if(count($post->tags) > 3)
                                                <span class="text-xs text-gray-500">+{{ count($post->tags) - 3 }}</span>
                                            @endif
                                        </div>
                                        @endif
                                    </div>

                                    <!-- Status & Stats -->
                                    <div class="flex-shrink-0 ml-4">
                                        <div class="text-right space-y-3">
                                            <!-- Status Toggle -->
                                            <div class="flex items-center justify-end space-x-2">
                                                <label class="inline-flex items-center">
                                                    <input type="checkbox"
                                                           class="toggle-published rounded border-gray-300 text-green-600 focus:ring-green-500"
                                                           data-id="{{ $post->id }}"
                                                           {{ $post->is_published ? 'checked' : '' }}>
                                                    <span class="ml-1 text-sm {{ $post->is_published ? 'text-green-600' : 'text-red-600' }}">
                                                        {{ $post->is_published ? 'Yayında' : 'Taslak' }}
                                                    </span>
                                                </label>
                                            </div>

                                            <!-- Stats -->
                                            <div class="flex items-center justify-end space-x-3 text-sm text-gray-500">
                                                <div class="flex items-center" title="Görüntülenme">
                                                    <i class="fas fa-eye mr-1"></i>
                                                    {{ number_format($post->view_count ?? 0) }}
                                                </div>
                                                <div class="flex items-center" title="Yorum">
                                                    <i class="fas fa-comments mr-1"></i>
                                                    {{ $post->comments_count ?? 0 }}
                                                </div>
                                            </div>

                                            <!-- Actions -->
                                            <div class="flex items-center justify-end space-x-1">
                                                <a href="{{ route('admin.posts.show', $post) }}"
                                                   class="p-2 text-gray-400 hover:text-gray-600 transition-colors rounded-md hover:bg-gray-100"
                                                   title="Görüntüle">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.posts.edit', $post) }}"
                                                   class="p-2 text-gray-400 hover:text-blue-600 transition-colors rounded-md hover:bg-blue-50"
                                                   title="Düzenle">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button onclick="deletePost({{ $post->id }}, '{{ addslashes($post->getTranslation('title') ?? 'Bu yazı') }}')"
                                                        class="p-2 text-gray-400 hover:text-red-600 transition-colors rounded-md hover:bg-red-50"
                                                        title="Sil">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
        <div class="pb-6">
            <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                {{ $posts->appends(request()->query())->links() }}
            </div>
        </div>
        @endif

        @else
        <!-- Empty State -->
        <div class="pb-6">
            <div class="bg-white border border-gray-200 rounded-lg p-12 text-center shadow-sm">
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-file-alt text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Henüz yazı yok</h3>
                <p class="text-gray-500 mb-6">İlk blog yazınızı oluşturarak başlayın.</p>
                <a href="{{ route('admin.posts.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-black border border-black rounded-md text-sm font-medium text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2 transition duration-150 ease-in-out">
                    <i class="fas fa-plus mr-2"></i>
                    İlk Yazıyı Oluştur
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Bulk Action Form -->
<form id="bulk-action-form" method="POST" action="{{ route('admin.posts.bulk-action') }}" style="display: none;">
    @csrf
    <input type="hidden" name="action" id="bulk-action-input">
    <div id="bulk-post-inputs"></div>
</form>
@endsection

@push('scripts')
<script>
// DOM Ready
document.addEventListener('DOMContentLoaded', function() {

    // Select all functionality
    const selectAllCheckbox = document.getElementById('select-all');
    const postCheckboxes = document.querySelectorAll('.post-checkbox');
    const bulkActionsDiv = document.getElementById('bulk-actions');
    const bulkActionSelect = document.getElementById('bulk-action-select');
    const applyBulkActionBtn = document.getElementById('apply-bulk-action');

    // Select all toggle
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            postCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            toggleBulkActions();
        });
    }

    // Individual checkbox change
    postCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const totalCheckboxes = postCheckboxes.length;
            const checkedCheckboxes = document.querySelectorAll('.post-checkbox:checked').length;

            if (selectAllCheckbox) {
                selectAllCheckbox.checked = checkedCheckboxes === totalCheckboxes;
            }
            toggleBulkActions();
        });
    });

    // Toggle bulk actions visibility
    function toggleBulkActions() {
        const checkedCount = document.querySelectorAll('.post-checkbox:checked').length;
        if (bulkActionsDiv) {
            if (checkedCount > 0) {
                bulkActionsDiv.classList.remove('hidden');
            } else {
                bulkActionsDiv.classList.add('hidden');
            }
        }
    }

    // Bulk action execution
    if (applyBulkActionBtn) {
        applyBulkActionBtn.addEventListener('click', function() {
            const action = bulkActionSelect.value;
            if (!action) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Uyarı', 'Lütfen bir işlem seçin.', 'warning');
                } else {
                    alert('Lütfen bir işlem seçin.');
                }
                return;
            }

            const selectedPosts = Array.from(document.querySelectorAll('.post-checkbox:checked')).map(cb => cb.value);

            if (selectedPosts.length === 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Uyarı', 'Lütfen en az bir yazı seçin.', 'warning');
                } else {
                    alert('Lütfen en az bir yazı seçin.');
                }
                return;
            }

            let confirmText = '';
            switch (action) {
                case 'publish':
                    confirmText = 'Seçilen yazıları yayınlamak istediğinizden emin misiniz?';
                    break;
                case 'unpublish':
                    confirmText = 'Seçilen yazıları taslak yapmak istediğinizden emin misiniz?';
                    break;
                case 'feature':
                    confirmText = 'Seçilen yazıları öne çıkarmak istediğinizden emin misiniz?';
                    break;
                case 'unfeature':
                    confirmText = 'Seçilen yazıları öne çıkarma listesinden çıkarmak istediğinizden emin misiniz?';
                    break;
                case 'delete':
                    confirmText = 'Seçilen yazıları silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!';
                    break;
            }

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Emin misiniz?',
                    text: confirmText,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Evet',
                    cancelButtonText: 'İptal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitBulkAction(action, selectedPosts);
                    }
                });
            } else {
                if (confirm(confirmText)) {
                    submitBulkAction(action, selectedPosts);
                }
            }
        });
    }

    function submitBulkAction(action, selectedPosts) {
        const form = document.getElementById('bulk-action-form');
        const actionInput = document.getElementById('bulk-action-input');
        const postInputsDiv = document.getElementById('bulk-post-inputs');

        if (form && actionInput && postInputsDiv) {
            actionInput.value = action;
            postInputsDiv.innerHTML = '';

            selectedPosts.forEach(postId => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'posts[]';
                input.value = postId;
                postInputsDiv.appendChild(input);
            });

            form.submit();
        }
    }

    // Toggle published status
    document.querySelectorAll('.toggle-published').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const postId = this.dataset.id;
            const statusText = this.nextElementSibling;

            fetch(`/admin/posts/${postId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    statusText.textContent = data.is_published ? 'Yayında' : 'Taslak';
                    statusText.className = `ml-1 text-sm ${data.is_published ? 'text-green-600' : 'text-red-600'}`;

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Başarılı!',
                            text: data.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                }
            })
            .catch(error => {
                this.checked = !this.checked;
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Hata!',
                        text: 'Durum güncellenirken bir hata oluştu.'
                    });
                } else {
                    alert('Durum güncellenirken bir hata oluştu.');
                }
            });
        });
    });
});

// Delete post function
function deletePost(postId, postTitle) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Emin misiniz?',
            text: `"${postTitle}" adlı yazıyı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Evet, Sil!',
            cancelButtonText: 'İptal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/posts/${postId}`;

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (csrfToken) {
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken;
                    form.appendChild(csrfInput);
                }

                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);

                document.body.appendChild(form);
                form.submit();
            }
        });
    } else {
        if (confirm(`"${postTitle}" adlı yazıyı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!`)) {
            // Create and submit form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/posts/${postId}`;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken;
                form.appendChild(csrfInput);
            }

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);

            document.body.appendChild(form);
            form.submit();
        }
    }
}
</script>
@endpush
