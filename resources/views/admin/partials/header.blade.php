<div class="flex items-center justify-between px-4 md:px-6 py-4">
    <!-- Mobile menu button -->
    <button id="mobile-menu-button" class="md:hidden text-gray-700 hover:text-gray-900 focus:outline-none focus:text-gray-900 p-2 rounded-lg hover:bg-gray-100 transition-colors">
        <i class="fas fa-bars text-lg"></i>
    </button>

    <!-- Breadcrumb or Page Title -->
    <div class="flex items-center">
        <nav class="hidden md:flex" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                        <i class="fas fa-home"></i>
                    </a>
                </li>
                @if(isset($breadcrumbs))
                    @foreach($breadcrumbs as $breadcrumb)
                        <li class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                            @if(isset($breadcrumb['url']))
                                <a href="{{ $breadcrumb['url'] }}" class="text-gray-600 hover:text-gray-900 transition-colors">
                                    {{ $breadcrumb['title'] }}
                                </a>
                            @else
                                <span class="text-gray-900 font-medium">{{ $breadcrumb['title'] }}</span>
                            @endif
                        </li>
                    @endforeach
                @endif
            </ol>
        </nav>
    </div>

    <!-- User menu -->
    <div class="flex items-center space-x-4">
        <!-- User dropdown -->
        <div class="relative dropdown">
            <button class="dropdown-toggle flex items-center text-sm rounded-lg p-2 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-200">
                <img class="h-8 w-8 rounded-full object-cover border-2 border-gray-200"
                     src="https://ui-avatars.com/api/?name=Admin&color=FFFFFF&background=111827"
                     alt="Admin">
                <span class="ml-2 text-gray-900 font-medium hidden sm:block">Admin</span>
                <i class="fas fa-chevron-down ml-2 text-gray-600 text-xs"></i>
            </button>

            <div class="dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                <div class="px-4 py-2 border-b border-gray-100">
                    <p class="text-sm font-medium text-gray-900">Admin</p>
                    <p class="text-xs text-gray-600">admin@example.com</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                        <i class="fas fa-sign-out-alt mr-2"></i>Çıkış Yap
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
