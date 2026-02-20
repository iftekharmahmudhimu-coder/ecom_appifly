<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Admin Panel') }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <div x-data="{
            sidebarOpen: false,
            sidebarCollapsed: false,
            init() {
                this.sidebarCollapsed = localStorage.getItem('admin-sidebar-collapsed') === 'true';
            }
        }"
        @toggle-sidebar.window="sidebarOpen = !sidebarOpen"
        @toggle-sidebar-collapse.window="
            sidebarCollapsed = !sidebarCollapsed;
            localStorage.setItem('admin-sidebar-collapsed', sidebarCollapsed);
        "
        class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 bg-[#f5f6f8] transform transition-all duration-300 lg:translate-x-0 lg:static lg:inset-auto"
               :class="[
                   sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                   sidebarCollapsed ? 'lg:w-24' : 'lg:w-72',
                   'w-72'
               ]">
            @include('partials.admin-sidebar')
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
                @include('partials.admin-navbar')
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-auto">
                <div class="container mx-auto px-4 py-8 max-w-7xl">
                    <!-- Alerts -->
                    @if ($errors->any())
                        <x-admin-alert type="error" title="Error">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </x-admin-alert>
                    @endif

                    @if (session('success'))
                        <x-admin-alert type="success" title="Success">
                            {{ session('success') }}
                        </x-admin-alert>
                    @endif

                    @if (session('error'))
                        <x-admin-alert type="error" title="Error">
                            {{ session('error') }}
                        </x-admin-alert>
                    @endif

                    @if (session('warning'))
                        <x-admin-alert type="warning" title="Warning">
                            {{ session('warning') }}
                        </x-admin-alert>
                    @endif

                    {{ $slot }}
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 py-4 px-6">
                <div class="flex justify-between items-center">
                    <p class="text-sm text-gray-600">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                    <p class="text-xs text-gray-500">v1.0 | Admin Panel</p>
                </div>
            </footer>
        </div>

        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-black bg-opacity-50 lg:hidden"></div>
    </div>

    @stack('scripts')
</body>
</html>
