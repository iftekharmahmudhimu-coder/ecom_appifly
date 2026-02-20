<div class="flex flex-col h-full bg-[#f5f6f8] border-r border-gray-200">
    <!-- Logo Section -->
    <div class="px-6 py-6 border-b border-gray-200">
        <div class="flex items-center gap-3">
            <div class="flex items-center justify-center w-8 h-8 rounded-md bg-pink-500 text-white font-bold text-sm">A</div>
            <p class="text-2xl font-extrabold tracking-wide text-slate-700">ADMIN</p>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-1">
        @php
            use App\Services\MenuService;
            $menus = MenuService::getMenusForUser(auth()->user());
        @endphp

        @forelse ($menus as $menu)
            @if ($menu['children'] && count($menu['children']) > 0)
                <!-- Menu with Submenu -->
                <div x-data="{ open: @js($menu['is_active']) }" class="space-y-1">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-2.5 text-gray-800 hover:bg-gray-200 rounded-lg transition group">
                        <div class="flex items-center gap-3">
                            <i data-lucide="{{ $menu['icon'] ?: 'circle' }}" class="w-5 h-5 text-slate-500"></i>
                            <span class="text-xl font-semibold leading-none">{{ $menu['name'] }}</span>
                        </div>
                        <span class="text-gray-500 text-xl leading-none" x-text="open ? '-' : '+'"></span>
                    </button>

                    <!-- Submenu Items -->
                    <div x-show="open" class="space-y-1 pl-4 ml-4 border-l border-gray-300">
                        @foreach ($menu['children'] as $submenu)
                            <a href="{{ $submenu['url'] }}"
                                class="flex items-center gap-3 px-4 py-2 text-lg text-gray-700 hover:bg-gray-200 rounded-lg transition
                                @if ($submenu['is_active']) bg-gray-200 text-blue-600 @endif">
                                <span
                                    class="w-2 h-2 rounded-full @if ($submenu['is_active']) bg-blue-500 @else bg-transparent @endif"></span>
                                @if ($submenu['icon'])
                                    <i data-lucide="{{ $submenu['icon'] }}" class="w-4 h-4 text-slate-500"></i>
                                @endif
                                <span>{{ $submenu['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <!-- Simple Menu Item (No Submenu) -->
                <a href="{{ $menu['url'] }}"
                    class="flex items-center gap-3 px-4 py-2.5 text-gray-800 hover:bg-gray-200 rounded-lg transition group
                    @if ($menu['is_active']) bg-gray-200 text-blue-600 @endif">
                    <i data-lucide="{{ $menu['icon'] ?: 'circle' }}" class="w-5 h-5 text-slate-500"></i>
                    <span class="text-xl font-semibold leading-none">{{ $menu['name'] }}</span>
                </a>
            @endif
        @empty
            <div class="px-4 py-3 text-sm text-gray-500 text-center">
                No menu items available
            </div>
    @endforelse
    </nav>

    <!-- User Profile Section at Bottom -->
    <div x-data="{ profileMenuOpen: false }" class="px-3 py-4 border-t border-gray-200 bg-white">
        <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition cursor-pointer"
            @click="profileMenuOpen = !profileMenuOpen">
            <div class="w-10 h-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>
</div>
