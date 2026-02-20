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
    <link rel="stylesheet" href="{{ asset('vendor/datatables/css/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/css/responsive.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/select2/select2.min.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .select2-container {
            width: 100% !important;
        }
        .select2-container .select2-selection--single,
        .select2-container .select2-selection--multiple {
            min-height: 42px;
            border: 1px solid #cbd5e1 !important;
            border-radius: 0.5rem !important;
        }
        .select2-container .select2-selection--single .select2-selection__rendered {
            line-height: 40px;
            padding-left: 10px;
        }
        .select2-container .select2-selection--single .select2-selection__arrow {
            height: 40px;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            margin-top: 6px;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-100">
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
        <aside class="fixed inset-y-0 left-0 z-30 bg-[#f5f6f8] transform transition-all duration-300 ease-in-out lg:relative lg:translate-x-0 overflow-y-auto"
               :class="[
                   sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                   sidebarCollapsed ? 'lg:w-24' : 'lg:w-72',
                   'w-72'
               ]">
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
    <script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('vendor/select2/select2.min.js') }}"></script>
    <script>
        function initSelect2(selector) {
            const targets = selector || '.js-select2, .select2';
            if (!window.jQuery || typeof window.jQuery.fn.select2 !== 'function') {
                return;
            }

            window.jQuery(targets).each(function () {
                const $el = window.jQuery(this);
                if ($el.data('select2')) {
                    return;
                }

                $el.select2({
                    placeholder: $el.data('placeholder') || 'Select an option',
                    allowClear: true,
                    width: '100%'
                });
            });
        }

        $(document).ready(function () {
            initSelect2();
        });
    </script>

    @stack('scripts')
</body>
</html>
