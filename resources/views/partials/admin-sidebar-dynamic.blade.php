<div class="flex flex-col h-full bg-white border-r border-gray-200">
    <!-- Logo Section -->
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-center h-10 bg-indigo-600 rounded-lg">
            <span class="text-white font-bold text-xl">AT</span>
        </div>
        <p class="text-xs text-gray-500 text-center mt-2">Admin Template</p>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-2">
        @php
            use App\Services\MenuService;
            $menus = MenuService::getMenusForUser(auth()->user());
        @endphp

        @forelse ($menus as $menu)
            @if ($menu['children'] && count($menu['children']) > 0)
                <!-- Menu with Submenu -->
                <div x-data="{ open: @js($menu['is_active']) }" class="space-y-1">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition group">
                        <div class="flex items-center gap-3">
                            @if ($menu['icon'])
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <!-- Icon rendering via Lucide -->
                                </svg>
                                <i data-lucide="{{ $menu['icon'] }}" class="w-5 h-5"></i>
                            @endif
                            <span class="text-sm font-medium">{{ $menu['name'] }}</span>
                        </div>
                        <svg :class="open && 'rotate-180'" class="w-4 h-4 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3">
                            </path>
                        </svg>
                    </button>

                    <!-- Submenu Items -->
                    <div x-show="open" class="space-y-1 pl-4">
                        @foreach ($menu['children'] as $submenu)
                            <a href="{{ $submenu['url'] }}"
                                class="flex items-center gap-3 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg transition
                                @if ($submenu['is_active']) bg-indigo-50 text-indigo-600 @endif">
                                @if ($submenu['icon'])
                                    <i data-lucide="{{ $submenu['icon'] }}" class="w-4 h-4"></i>
                                @endif
                                <span>{{ $submenu['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <!-- Simple Menu Item (No Submenu) -->
                <a href="{{ $menu['url'] }}"
                    class="flex items-center gap-3 px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition group
                    @if ($menu['is_active']) bg-indigo-50 text-indigo-600 @endif">
                    @if ($menu['icon'])
                        <i data-lucide="{{ $menu['icon'] }}" class="w-5 h-5"></i>
                    @endif
                    <span class="text-sm font-medium">{{ $menu['name'] }}</span>
                </a>
            @endif
        @empty
            <div class="px-4 py-3 text-sm text-gray-500 text-center">
                No menu items available
            </div>
        @endforelse
    </nav>

    <!-- User Profile Section at Bottom -->
    <div class="px-3 py-4 border-t border-gray-200">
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
