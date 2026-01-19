<!-- Sidebar -->
<div class="flex flex-col h-full text-white">
    <!-- Logo -->
    <div class="flex items-center justify-between px-6 py-6 border-b border-indigo-500">
        <div class="flex items-center gap-3">
            <div class="flex items-center justify-center w-10 h-10 bg-white rounded-lg">
                <i data-lucide="zap" class="w-6 h-6 text-indigo-600"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold">{{ config('app.name', 'Admin') }}</h1>
                <p class="text-xs text-indigo-200">Admin Panel</p>
            </div>
        </div>
        <button @click="sidebarOpen = false" class="lg:hidden">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-2">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-500 text-white' : 'text-indigo-100 hover:bg-indigo-500/30' }} transition">
            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
            <span class="font-medium">Dashboard</span>
        </a>

        <!-- Separator -->
        <div class="my-4 border-t border-indigo-500"></div>

        <!-- Management Section -->
        <div class="text-xs font-semibold text-indigo-200 uppercase tracking-wider px-4 py-2">Management</div>

        <!-- Users -->
        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-indigo-500 text-white' : 'text-indigo-100 hover:bg-indigo-500/30' }} transition">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span class="font-medium">Users</span>
        </a>

        <!-- Orders -->
        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-500 text-white' : 'text-indigo-100 hover:bg-indigo-500/30' }} transition">
            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
            <span class="font-medium">Orders</span>
        </a>

        <!-- Products -->
        <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-indigo-500 text-white' : 'text-indigo-100 hover:bg-indigo-500/30' }} transition">
            <i data-lucide="box" class="w-5 h-5"></i>
            <span class="font-medium">Products</span>
        </a>

        <!-- Separator -->
        <div class="my-4 border-t border-indigo-500"></div>

        <!-- Settings Section -->
        <div class="text-xs font-semibold text-indigo-200 uppercase tracking-wider px-4 py-2">Settings</div>

        <!-- Settings -->
        <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.settings') ? 'bg-indigo-500 text-white' : 'text-indigo-100 hover:bg-indigo-500/30' }} transition">
            <i data-lucide="settings" class="w-5 h-5"></i>
            <span class="font-medium">Settings</span>
        </a>
    </nav>

    <!-- User Profile at Bottom -->
    <div class="px-3 py-6 border-t border-indigo-500">
        <div class="flex items-center gap-3 px-4 py-3 bg-indigo-500/50 rounded-lg">
            <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" alt="{{ Auth::user()->name }}" class="w-10 h-10 rounded-full object-cover">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-indigo-200 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
