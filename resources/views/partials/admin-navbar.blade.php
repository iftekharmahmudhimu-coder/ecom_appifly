<!-- Admin Navbar -->
<div class="flex items-center justify-between px-4 py-3 md:px-6 bg-white" x-data>
    <!-- Left Side -->
    <div class="flex items-center gap-4">
        <!-- Mobile Sidebar Toggle -->
        <button @click="window.dispatchEvent(new CustomEvent('toggle-sidebar'))" class="lg:hidden inline-flex items-center justify-center p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition" aria-label="Toggle sidebar">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>

        <!-- Desktop Sidebar Collapse Toggle -->
        <button @click="window.dispatchEvent(new CustomEvent('toggle-sidebar-collapse'))"
            class="hidden lg:inline-flex items-center justify-center p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition"
            :aria-label="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            title="Toggle sidebar width">
            <i x-show="!sidebarCollapsed" data-lucide="panel-left-close" class="w-5 h-5"></i>
            <i x-show="sidebarCollapsed" data-lucide="panel-left-open" class="w-5 h-5"></i>
        </button>

        <!-- Logo/Branding on Mobile -->
        <div class="lg:hidden">
            <h2 class="text-lg font-bold text-indigo-600">{{ config('app.name', 'Admin') }}</h2>
        </div>

        <!-- Breadcrumb - Hidden on mobile -->
        <div class="hidden md:block">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-indigo-600 transition">Dashboard</a>
                <span class="text-gray-300">/</span>
                <span class="text-gray-900 font-medium">{{ $breadcrumb ?? 'Admin' }}</span>
            </nav>
        </div>
    </div>

    <!-- Right Side -->
    <div class="flex items-center gap-2 md:gap-4">
        <!-- Search - Hidden on mobile -->
        <div class="hidden md:flex items-center gap-2 px-3 py-2 bg-gray-100 rounded-lg">
            <i data-lucide="search" class="w-4 h-4 text-gray-600"></i>
            <input type="text" placeholder="Search..." class="bg-gray-100 border-none outline-none text-sm w-40 placeholder-gray-600">
        </div>

        <!-- Notifications -->
        <div class="relative" x-data="{ notifOpen: false }">
            <button @click="notifOpen = !notifOpen" class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition relative" aria-label="Notifications">
                <i data-lucide="bell" class="w-5 h-5"></i>
                <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>

            <!-- Notifications Dropdown -->
            <div x-show="notifOpen" @click.away="notifOpen = false" x-transition class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl z-50 border border-gray-200">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-900">Notifications</h3>
                </div>
                <div class="max-h-96 overflow-y-auto">
                    <div class="p-4 hover:bg-gray-50 cursor-pointer border-b">
                        <p class="text-sm font-medium text-gray-900">New order received</p>
                        <p class="text-xs text-gray-600 mt-1">5 minutes ago</p>
                    </div>
                    <div class="p-4 text-center text-sm text-gray-600">
                        No more notifications
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Dropdown -->
        <div class="relative" x-data="{ profileOpen: false }">
            <button @click="profileOpen = !profileOpen" class="flex items-center gap-2 p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition" aria-label="Profile">
                <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full object-cover">
                <span class="hidden md:inline text-sm font-medium text-gray-900 truncate max-w-[120px]">{{ Auth::user()->name }}</span>
                <i data-lucide="chevron-down" class="w-4 h-4 hidden md:block"></i>
            </button>

            <!-- Profile Dropdown Menu -->
            <div x-show="profileOpen" @click.away="profileOpen = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50 border border-gray-200 overflow-hidden">
                <div class="p-4 border-b border-gray-200">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-600 truncate">{{ Auth::user()->email }}</p>
                </div>
                
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                    <i data-lucide="user" class="w-4 h-4 flex-shrink-0"></i>
                    <span>My Profile</span>
                </a>
                
                <a href="{{ route('admin.settings') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                    <i data-lucide="settings" class="w-4 h-4 flex-shrink-0"></i>
                    <span>Settings</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                        <i data-lucide="log-out" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
