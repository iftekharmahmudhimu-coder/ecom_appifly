<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Admin Panel') }}</title>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div x-data="{ sidebarOpen: false }" @toggle-sidebar.window="sidebarOpen = !sidebarOpen" class="flex h-screen bg-gray-100">
        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" 
             @click="sidebarOpen = false" 
             x-transition:enter="transition ease-in-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in-out duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden">
        </div>

        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-gradient-to-b from-indigo-600 to-indigo-700 transform transition-transform duration-300 ease-in-out lg:relative lg:translate-x-0 overflow-y-auto"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            @include('partials.admin-sidebar')
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col w-full lg:w-auto overflow-hidden">
            <!-- Top Navigation -->
            <header class="bg-white border-b border-gray-200 sticky top-0 z-10 shadow-sm">
                @include('partials.admin-navbar')
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                    <!-- Session Alerts -->
                    @if ($errors->any())
                        <x-admin-alert type="error" title="Validation Error">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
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

                    <!-- Page Content -->
                    <div class="space-y-6">
                        {{ $slot }}
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 py-4 px-4 sm:px-6 flex-shrink-0">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-4 text-xs sm:text-sm text-gray-600">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'Admin Panel') }}. All rights reserved.</p>
                    <p>v1.0 | Admin Panel</p>
                </div>
            </footer>
        </div>
    </div>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    @stack('scripts')
</body>
</html>
