<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | {{ config('app.name', 'AdminPanel') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">

    <div class="flex min-h-screen overflow-hidden" x-data="{ sidebarOpen: true }">
        
        @include('partials.sidebar')

        <div class="relative flex flex-1 flex-col overflow-y-auto overflow-x-hidden">
            
            @include('partials.navbar')

            <main class="p-4 md:p-6 2xl:p-10">
                <div class="mx-auto max-w-screen-2xl">
                    
                    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="text-2xl font-bold text-slate-800">
                            @yield('page_heading')
                        </h2>
                        @yield('page_actions')
                    </div>

                    @include('partials.alerts')

                    @yield('content')
                    
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>