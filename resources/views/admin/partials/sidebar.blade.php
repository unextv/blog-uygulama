<div class="flex flex-col h-full bg-white">
    <!-- Logo -->
    <div class="flex items-center justify-center py-6 px-6 border-b border-gray-200">
        <div class="flex items-center">
            <i class="fas fa-blog text-2xl text-gray-900 mr-3"></i>
            <span class="text-xl font-bold text-gray-900">Blog Admin</span>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 py-6 space-y-2">
        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-900 text-white shadow-lg' : '' }}">
            <i class="fas fa-tachometer-alt mr-3 w-5"></i>
            <span class="font-medium">Dashboard</span>
        </a>

        <!-- Kategoriler -->
        <a href="{{ route('admin.categories.index') }}"
           class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-900 text-white shadow-lg' : '' }}">
            <i class="fas fa-tags mr-3 w-5"></i>
            <span class="font-medium">Kategoriler</span>
        </a>

        <!-- Blog Yazıları -->
        <a href="{{ route('admin.posts.index') }}"
           class="flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-gray-100 hover:text-gray-900 transition-all duration-200 {{ request()->routeIs('admin.posts.*') ? 'bg-gray-900 text-white shadow-lg' : '' }}">
            <i class="fas fa-file-alt mr-3 w-5"></i>
            <span class="font-medium">Blog Yazıları</span>
        </a>
    </nav>

    <!-- User Info -->
    <div class="px-4 py-4 border-t border-gray-200">
        <div class="flex items-center p-3 rounded-lg bg-gray-50">
            <img class="h-10 w-10 rounded-full object-cover border-2 border-gray-200"
                 src="https://ui-avatars.com/api/?name=Admin&color=FFFFFF&background=111827"
                 alt="Admin">
            <div class="ml-3 min-w-0 flex-1">
                <p class="text-sm font-medium text-gray-900 truncate">Admin</p>
                <p class="text-xs text-gray-600 truncate">admin@example.com</p>
            </div>
        </div>
    </div>
</div>
