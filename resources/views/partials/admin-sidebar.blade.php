<div class="flex h-full flex-col border-r border-slate-200 bg-slate-50/95">
    <div class="border-b border-slate-200 px-4 py-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-2 py-1 transition hover:bg-white/70"
            :class="sidebarCollapsed ? 'justify-center' : ''">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-blue-500 text-sm font-bold text-white shadow-sm">
                A
            </div>
            <div x-show="!sidebarCollapsed" x-transition.opacity.duration.150ms class="min-w-0">
                <p class="text-sm font-semibold tracking-wide text-slate-900">{{ config('app.name', 'Admin Panel') }}</p>
                <p class="text-xs text-slate-500">Control Center</p>
            </div>
        </a>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5">
        @php
            use App\Services\MenuService;
            $menus = MenuService::getMenusForUser(auth()->user());
        @endphp

        @forelse ($menus as $menu)
            @php
                $hasRoute = !empty($menu['url']) && $menu['url'] !== '#';
                $childActive = !empty($menu['children']) && collect($menu['children'])->contains(fn ($child) => !empty($child['is_active']));
                $parentActive = !empty($menu['is_active']) || $childActive;
            @endphp

            @if (!empty($menu['children']))
                <div x-data="{ open: @js($parentActive) }" class="space-y-1">
                    <{!! $hasRoute ? 'a href="' . $menu['url'] . '"' : 'button type="button"' !!}
                        title="{{ $menu['name'] }}"
                        @if(!$hasRoute) @click="open = !open" @endif
                        class="group flex w-full items-center rounded-xl py-2.5 text-sm font-medium transition {{ $parentActive ? 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-100' : 'text-slate-700 hover:bg-white hover:text-slate-900' }}"
                        :class="sidebarCollapsed ? 'justify-center px-3' : 'justify-between px-4'">
                        
                        <div class="flex items-center gap-3">
                            <i data-lucide="{{ $menu['icon'] ?: 'circle' }}" class="h-5 w-5 shrink-0 {{ $parentActive ? 'text-indigo-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                            <span x-show="!sidebarCollapsed" x-transition.opacity.duration.150ms>{{ $menu['name'] }}</span>
                        </div>

                        @if(!$hasRoute)
                            <div x-show="!sidebarCollapsed" 
                                @click.prevent="open = !open" 
                                class="p-1 hover:bg-indigo-200/50 rounded-md transition-colors">
                                <i data-lucide="chevron-down" 
                                class="h-4 w-4 text-slate-400 transition-transform"
                                :class="open ? 'rotate-180 text-indigo-600' : ''"></i>
                            </div>
                        @endif
                    </{!! $hasRoute ? 'a' : 'button' !!}>

                    <div x-show="open && !sidebarCollapsed" x-transition class="space-y-1 border-l border-slate-200 pl-5">
                        @foreach ($menu['children'] as $submenu)
                            <a href="{{ $submenu['url'] }}"
                                class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ $submenu['is_active'] ? 'bg-indigo-100/70 text-indigo-700' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}">
                                <span class="h-2 w-2 rounded-full {{ $submenu['is_active'] ? 'bg-indigo-500' : 'bg-slate-300 group-hover:bg-slate-400' }}"></span>
                                <span class="font-medium">{{ $submenu['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                @if($menu['url'])
                    <a href="{{ $menu['url'] }}"
                        title="{{ $menu['name'] }}"
                        class="group flex items-center rounded-xl py-2.5 text-sm font-medium transition {{ $menu['is_active'] ? 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-100' : 'text-slate-700 hover:bg-white hover:text-slate-900' }}"
                        :class="sidebarCollapsed ? 'justify-center px-3' : 'gap-3 px-4'">
                        <i data-lucide="{{ $menu['icon'] ?: 'circle' }}" class="h-5 w-5 shrink-0 {{ $menu['is_active'] ? 'text-indigo-600' : 'text-slate-500 group-hover:text-slate-700' }}"></i>
                        <span x-show="!sidebarCollapsed" x-transition.opacity.duration.150ms>{{ $menu['name'] }}</span>
                    </a>
                @endif
            @endif
        @empty
            <div class="rounded-lg bg-white px-4 py-3 text-center text-sm text-slate-500">
                No menu items available
            </div>
        @endforelse
    </nav>

    <div class="border-t border-slate-200 bg-white px-3 py-3">
        <div class="flex items-center rounded-xl p-2 transition hover:bg-slate-50" :class="sidebarCollapsed ? 'justify-center' : 'gap-3'">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div x-show="!sidebarCollapsed" x-transition.opacity.duration.150ms class="min-w-0">
                <p class="truncate text-sm font-medium text-slate-900">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>
</div>
