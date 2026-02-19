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
        @php
            use App\Services\MenuService;
            $menus = MenuService::getMenusForUser(auth()->user());
        @endphp

        @forelse($menus as $menu)
            @if($menu['children'] && count($menu['children']) > 0)
                <!-- Menu with Submenu -->
                <div x-data="{ open: @js($menu['is_active']) }" class="space-y-1">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-lg {{ $menu['is_active'] ? 'bg-indigo-500 text-white' : 'text-indigo-100 hover:bg-indigo-500/30' }} transition group">
                        <div class="flex items-center gap-3">
                            @if($menu['icon'])
                                <i data-lucide="{{ str($menu['icon'])->kebab() }}" class="w-5 h-5"></i>
                            @endif
                            <span class="font-medium">{{ $menu['name'] }}</span>
                        </div>
                        <svg :class="open && 'rotate-180'" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                    </button>

                    <!-- Submenu Items -->
                    <div x-show="open" class="space-y-1 pl-4">
                        @foreach($menu['children'] as $submenu)
                            <a href="{{ $submenu['url'] }}" class="flex items-center gap-3 px-4 py-2 rounded-lg text-indigo-100 hover:bg-indigo-500/30 transition {{ $submenu['is_active'] ? 'bg-indigo-500 text-white' : '' }}">
                                @if($submenu['icon'])
                                    <i data-lucide="{{ str($submenu['icon'])->kebab() }}" class="w-4 h-4"></i>
                                @endif
                                <span class="font-medium text-sm">{{ $submenu['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <!-- Simple Menu Item (No Submenu) -->
                <a href="{{ $menu['url'] }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ $menu['is_active'] ? 'bg-indigo-500 text-white' : 'text-indigo-100 hover:bg-indigo-500/30' }} transition group">
                    @if($menu['icon'])
                        <i data-lucide="{{ str($menu['icon'])->kebab() }}" class="w-5 h-5"></i>
                    @endif
                    <span class="font-medium">{{ $menu['name'] }}</span>
                </a>
            @endif
        @empty
            <!-- Fallback Menu for Superadmin -->
            <div class="px-4 py-3 text-sm text-indigo-200 text-center">
                <p class="mb-3">No menu items available</p>
                @if(auth()->user()->is_superadmin)
                    <a href="{{ route('admin.menus.index') }}" class="block px-4 py-2 rounded-lg bg-indigo-500 text-white hover:bg-indigo-600 transition text-sm">
                        Manage Menus
                    </a>
                @endif
            </div>
        @endforelse

        <!-- Separator -->
        @if($menus->count() > 0)
            <div class="my-4 border-t border-indigo-500"></div>
        @endif

        @if(auth()->user()->is_superadmin || auth()->user()->can('manage_orders'))
            <a href="{{ route('admin.pos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.pos.*') ? 'bg-indigo-500 text-white' : 'text-indigo-100 hover:bg-indigo-500/30' }} transition group">
                <i data-lucide="monitor-smartphone" class="w-5 h-5"></i>
                <span class="font-medium">POS</span>
            </a>
        @endif

        <!-- Menus Management Link (Fallback for superadmin/authorized users) -->
        @if(auth()->user()->is_superadmin || auth()->user()->can('manage_menus'))
            <a href="{{ route('admin.menus.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.menus.*') ? 'bg-indigo-500 text-white' : 'text-indigo-100 hover:bg-indigo-500/30' }} transition group">
                <i data-lucide="settings" class="w-5 h-5"></i>
                <span class="font-medium">Menus</span>
            </a>
        @endif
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
