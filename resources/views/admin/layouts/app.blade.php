<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Blog Admin Panel</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'admin-primary': '#000000',
                        'admin-secondary': '#1f2937',
                        'admin-gray': '#6b7280',
                        'admin-light-gray': '#f3f4f6',
                        'admin-border': '#e5e7eb',
                    },
                    fontFamily: {
                        'admin': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    spacing: {
                        '18': '4.5rem',
                        '88': '22rem',
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        :root {
            --admin-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --admin-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --admin-shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --admin-radius: 0.5rem;
        }


        body {
            font-family: 'Inter', system-ui, sans-serif;
            font-feature-settings: 'cv03', 'cv04', 'cv11';
        }


        .sidebar-transition {
            transition: var(--admin-transition);
        }


        .dropdown-menu {
            display: none;
            animation: fadeIn 0.15s ease-out;
        }

        .dropdown-menu.show {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-0.5rem); }
            to { opacity: 1; transform: translateY(0); }
        }


        .btn-hover-effect {
            transition: var(--admin-transition);
        }

        .btn-hover-effect:hover {
            transform: translateY(-1px);
            box-shadow: var(--admin-shadow-lg);
        }


        .form-control:focus {
            border-color: #000000;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
        }


        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }


        @media (max-width: 768px) {
            .table-responsive-mobile {
                font-size: 0.875rem;
            }

            .table-responsive-mobile th,
            .table-responsive-mobile td {
                padding: 0.5rem 0.25rem;
            }
        }


        @media (max-width: 1024px) {
            .sidebar-hidden {
                transform: translateX(-100%);
            }
        }


        .loading-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>

    @stack('styles')
</head>
<<body class="bg-white font-admin antialiased text-black">
    <!-- Ana Konteyner -->
    <div class="flex h-screen bg-white overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar-transition fixed inset-y-0 left-0 z-50 w-64 lg:w-72 bg-white border-r border-admin-border shadow-xl lg:relative lg:translate-x-0 lg:static lg:inset-0">
            @include('admin.partials.sidebar')
        </aside>

        <!-- Ana İçerik Alanı -->
        <div class="flex-1 flex flex-col min-h-0 bg-white">
            <!-- Üst Navbar -->
            <header class="bg-white shadow-sm border-b border-admin-border flex-shrink-0">
                @include('admin.partials.header')
            </header>

            <!-- İçerik Alanı -->
            <main class="flex-1 overflow-y-auto custom-scrollbar bg-admin-light-gray">
                <div class="p-4 sm:p-6 lg:p-8 max-w-full">
                    <!-- Sayfa Başlığı -->
                    @if(isset($pageTitle) || View::hasSection('page-title'))
                    <div class="mb-6 lg:mb-8">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-2 sm:space-y-0">
                            <div>
                                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-black leading-tight">
                                    @yield('page-title', $pageTitle ?? 'Dashboard')
                                </h1>
                                @if(isset($pageDescription) || View::hasSection('page-description'))
                                    <p class="mt-2 text-sm sm:text-base text-admin-gray leading-relaxed">
                                        @yield('page-description', $pageDescription ?? '')
                                    </p>
                                @endif
                            </div>
                            @if(View::hasSection('page-actions'))
                                <div class="flex-shrink-0">
                                    @yield('page-actions')
                                </div>
                            @endif
                        </div>
                        <div class="mt-4 h-px bg-admin-border"></div>
                    </div>
                    @endif

                    <!-- Başarı Mesajı -->
                    @if(session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-400 rounded-r-lg shadow-sm" role="alert">
                        <div class="flex items-center p-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400 text-lg"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-green-800 font-medium text-sm sm:text-base">{{ session('success') }}</p>
                            </div>
                            <div class="ml-auto flex-shrink-0">
                                <button type="button" class="inline-flex text-green-400 hover:text-green-600 transition-colors duration-200" onclick="this.closest('.bg-green-50').remove()">
                                    <i class="fas fa-times text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Hata Mesajı -->
                    @if(session('error'))
                    <div class="mb-6 bg-red-50 border-l-4 border-red-400 rounded-r-lg shadow-sm" role="alert">
                        <div class="flex items-center p-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-400 text-lg"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-red-800 font-medium text-sm sm:text-base">{{ session('error') }}</p>
                            </div>
                            <div class="ml-auto flex-shrink-0">
                                <button type="button" class="inline-flex text-red-400 hover:text-red-600 transition-colors duration-200" onclick="this.closest('.bg-red-50').remove()">
                                    <i class="fas fa-times text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Doğrulama Hataları -->
                    @if($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-400 rounded-r-lg shadow-sm" role="alert">
                        <div class="p-4">
                            <div class="flex items-center mb-2">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle text-red-400 text-lg"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-red-800 font-semibold text-sm sm:text-base">Doğrulama Hataları</h3>
                                </div>
                            </div>
                            <ul class="mt-3 space-y-1 text-red-700">
                                @foreach($errors->all() as $error)
                                    <li class="flex items-start text-sm">
                                        <i class="fas fa-dot-circle text-red-400 text-xs mt-1.5 mr-2 flex-shrink-0"></i>
                                        <span>{{ $error }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif

                    <!-- Ana İçerik -->
                    <div class="bg-white rounded-xl shadow-sm border border-admin-border overflow-hidden">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Mobil Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden hidden transition-opacity duration-300"></div>

    <!-- Yükleme Göstergesi -->
    <div id="loading-indicator" class="fixed top-4 right-4 z-50 hidden">
        <div class="bg-white rounded-lg shadow-lg border border-admin-border p-3 flex items-center space-x-2">
            <div class="loading-spinner w-4 h-4 border-2 border-admin-gray border-t-black rounded-full"></div>
            <span class="text-sm text-admin-gray font-medium">Yükleniyor...</span>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Mobil Sidebar Toggle
            $('#mobile-menu-button, #sidebar-toggle').on('click', function() {
                const sidebar = $('#sidebar');
                const overlay = $('#sidebar-overlay');

                sidebar.toggleClass('sidebar-hidden');
                overlay.toggleClass('hidden');

                if (window.innerWidth < 1024) {
                    $('body').toggleClass('overflow-hidden');
                }
            });

            $('#sidebar-overlay').on('click', function() {
                $('#sidebar').addClass('sidebar-hidden');
                $(this).addClass('hidden');
                $('body').removeClass('overflow-hidden');
            });

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    $('#sidebar').addClass('sidebar-hidden');
                    $('#sidebar-overlay').addClass('hidden');
                    $('body').removeClass('overflow-hidden');
                }
            });

            // Dropdown menü yönetimi
            $('.dropdown-toggle').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const dropdown = $(this).next('.dropdown-menu');
                const isVisible = dropdown.hasClass('show');

                $('.dropdown-menu').removeClass('show');

                if (!isVisible) {
                    dropdown.addClass('show');
                }
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('.dropdown').length) {
                    $('.dropdown-menu').removeClass('show');
                }
            });

            // CSRF token ayarı
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Silme onayı modalı
            $(document).on('click', '.btn-delete', function(e) {
                e.preventDefault();

                const form = $(this).closest('form');
                const itemName = $(this).data('name') || 'bu öğeyi';
                const itemType = $(this).data('type') || 'kayıt';

                Swal.fire({
                    title: 'Emin misiniz?',
                    text: `${itemName} ${itemType}nı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#000000',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: '<i class="fas fa-trash mr-2"></i>Evet, Sil!',
                    cancelButtonText: '<i class="fas fa-times mr-2"></i>İptal',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn bg-black text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors mr-2',
                        cancelButton: 'btn bg-gray-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-600 transition-colors'
                    },
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        return new Promise((resolve) => {
                            // Yükleme göstergesi
                            $('#loading-indicator').removeClass('hidden');
                            resolve();
                        });
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    } else {
                        $('#loading-indicator').addClass('hidden');
                    }
                });
            });

            // Form gönderimi sırasında yükleme göstergesi
            $('form').on('submit', function() {
                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.html();

                submitBtn.prop('disabled', true);
                submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>İşleniyor...');

                $('#loading-indicator').removeClass('hidden');

                setTimeout(() => {
                    submitBtn.prop('disabled', false);
                    submitBtn.html(originalText);
                    $('#loading-indicator').addClass('hidden');
                }, 10000);
            });

            // Tooltip başlatma
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Sayfa yükleme animasyonu
            $(window).on('load', function() {
                $('#loading-indicator').addClass('hidden');
                $('body').addClass('loaded');
            });

            function handleResponsiveTables() {
                if (window.innerWidth < 768) {
                    $('.table').addClass('table-responsive-mobile');
                } else {
                    $('.table').removeClass('table-responsive-mobile');
                }
            }

            handleResponsiveTables();
            $(window).on('resize', handleResponsiveTables);

            // Smooth scroll
            $('a[href^="#"]').on('click', function(e) {
                const target = $(this.getAttribute('href'));
                if (target.length) {
                    e.preventDefault();
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top - 100
                    }, 500);
                }
            });

            // Auto-hide alerts
            setTimeout(() => {
                $('.alert').not('.alert-permanent').fadeOut(500);
            }, 5000);
        });

        // Window resize handler
        $(window).on('resize', function() {
            if (window.innerWidth >= 1024) {
                $('#sidebar').removeClass('sidebar-hidden');
                $('#sidebar-overlay').addClass('hidden');
                $('body').removeClass('overflow-hidden');
            }
        });

        function showPageLoading() {
            $('#loading-indicator').removeClass('hidden');
        }

        function hidePageLoading() {
            $('#loading-indicator').addClass('hidden');
        }

        // Global AJAX hata yönetimi
        $(document).ajaxError(function(event, xhr, settings, thrownError) {
            hidePageLoading();

            Swal.fire({
                title: 'Hata!',
                text: 'Bir hata oluştu. Lütfen tekrar deneyin.',
                icon: 'error',
                confirmButtonColor: '#000000',
                customClass: {
                    confirmButton: 'btn bg-black text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors'
                }
            });
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/lang/summernote-tr-TR.min.js"></script>


    <script src="{{ asset('js/admin-summernote.js') }}"></script>

    @stack('scripts')
</body>
</html>
