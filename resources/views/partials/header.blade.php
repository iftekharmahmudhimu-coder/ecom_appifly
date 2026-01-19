<header class="app-header flex items-center justify-between px-6 py-4 shadow-md bg-white">
    {{-- Logo --}}
    <div class="flex items-center gap-3">
        <img src="{{ asset('assets/images/logo.png') }}" class="h-10" alt="Logo">
        <span class="text-lg font-semibold text-gray-800">Ecommerce Admin</span>
    </div>

    {{-- Page Title --}}
    <div class="hidden md:block text-gray-500">
        <h1 class="text-lg font-medium">@yield('page_title', 'Dashboard')</h1>
    </div>

    {{-- User Dropdown --}}
    <div class="relative">
        <button class="user-btn flex items-center gap-2 focus:outline-none">
            <img src="{{ auth()->user()->avatar_url ?? asset('assets/images/avatar.png') }}" alt="Avatar">
            <span class="hidden md:inline">{{ auth()->user()->name }}</span>
        </button>

        <div class="absolute right-0 mt-2 w-48 bg-white shadow-lg rounded-md hidden user-menu">
            <div class="px-4 py-2 text-gray-700">
                <div class="font-semibold">{{ auth()->user()->name }}</div>
                <div class="text-sm text-gray-400">{{ auth()->user()->email }}</div>
            </div>
            <hr>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-4 py-2 text-red-500 hover:bg-gray-100">Logout</button>
            </form>
        </div>
    </div>
</header>
