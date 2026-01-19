@props(['type' => 'info', 'title' => '', 'dismissible' => true])

@php
    $bgColor = match($type) {
        'success' => 'bg-green-50',
        'error' => 'bg-red-50',
        'warning' => 'bg-yellow-50',
        'info' => 'bg-blue-50',
        default => 'bg-gray-50',
    };
    
    $borderColor = match($type) {
        'success' => 'border-green-200',
        'error' => 'border-red-200',
        'warning' => 'border-yellow-200',
        'info' => 'border-blue-200',
        default => 'border-gray-200',
    };
    
    $textColor = match($type) {
        'success' => 'text-green-800',
        'error' => 'text-red-800',
        'warning' => 'text-yellow-800',
        'info' => 'text-blue-800',
        default => 'text-gray-800',
    };
    
    $iconColor = match($type) {
        'success' => 'text-green-600',
        'error' => 'text-red-600',
        'warning' => 'text-yellow-600',
        'info' => 'text-blue-600',
        default => 'text-gray-600',
    };
    
    $icon = match($type) {
        'success' => 'M9 12l2 2 4-4m7 8a9 9 0 11-18 0 9 9 0 0118 0z',
        'error' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
        'warning' => 'M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'info' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        default => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
    };
@endphp

<div x-data="{ show: true }" x-show="show" class="mb-4 rounded-lg border {{ $borderColor }} {{ $bgColor }} p-4" role="alert">
    <div class="flex">
        <!-- Icon -->
        <svg class="flex-shrink-0 h-5 w-5 {{ $iconColor }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="{{ $icon }}" clip-rule="evenodd" />
        </svg>

        <!-- Content -->
        <div class="ml-3">
            @if($title)
                <h3 class="text-sm font-semibold {{ $textColor }}">{{ $title }}</h3>
            @endif
            <div class="text-sm {{ $textColor }} mt-{{ $title ? '1' : '0' }}">
                {{ $slot }}
            </div>
        </div>

        <!-- Dismiss Button -->
        @if($dismissible)
            <button @click="show = false" class="ml-auto text-gray-400 hover:text-gray-600 transition">
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        @endif
    </div>
</div>
