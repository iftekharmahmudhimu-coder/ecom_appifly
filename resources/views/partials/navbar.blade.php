<!-- Navbar -->
<header class="sticky top-0 z-30 flex w-full bg-white border-b border-slate-200">
    <div class="flex flex-grow items-center justify-between px-4 py-4 shadow-2 md:px-6 2xl:px-11">
        <!-- Sidebar toggle -->
        <div class="flex items-center gap-2 sm:gap-4">
            <button @click.stop="sidebarOpen = !sidebarOpen" class="block lg:hidden">
                <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20">
                    <path d="M3 5h14M3 10h14M3 15h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <!-- Profile Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 focus:outline-none">
                <img class="h-8 w-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url ?? '/default-avatar.png' }}" alt="Profile">
                <span class="hidden sm:inline text-sm font-medium">{{ Auth::user()->name ?? 'User' }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white border rounded shadow-md py-1 z-50">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-slate-100">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm hover:bg-slate-100">Logout</button>
                </form>
            </div>
        </div>
    </div>
</header>

<!-- Sidebar -->
<aside class="fixed inset-y-0 left-0 z-20 w-64 bg-white border-r shadow-md transform lg:translate-x-0 transition-transform duration-300" 
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" x-data="{ sidebarOpen: false }">
    <div class="flex flex-col h-full">
        <div class="flex items-center justify-between px-4 py-4 border-b">
            <h2 class="text-lg font-semibold">Menu</h2>
            <button @click="sidebarOpen = false" class="lg:hidden">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto py-4">
            @php
                $menuItems = [
                    ['title' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'M3 3h18v18H3z'],
                ];
            @endphp

            @foreach($menuItems as $item)
            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 rounded">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="{{ $item['icon'] }}" />
                </svg>
                <span>{{ $item['title'] }}</span>
            </a>
            @endforeach
        </nav>
    </div>
</aside>

<!-- Overlay for mobile -->
<div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black bg-opacity-30 z-10 lg:hidden"></div>
