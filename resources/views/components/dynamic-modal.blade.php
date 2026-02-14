@props([
    'name' => 'dynamic-modal',
    'title' => 'Modal',
    'action' => '#',
    'method' => 'POST',
    'submitText' => 'Save',
    'cancelText' => 'Cancel',
    'submitColor' => 'blue',
    'maxWidth' => 'md',
    'storeRoute' => '#',
    'updateRouteBase' => '#'
])

@php
    $maxWidthClass = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
    ][$maxWidth] ?? 'sm:max-w-md';
@endphp

<x-modal :name="$name" :show="false" :max-width="$maxWidth" data-modal-edit="{{ $name }}" data-store-route="{{ $storeRoute }}" data-update-route-base="{{ $updateRouteBase }}">
    <div class="bg-white rounded-lg shadow-lg">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h2 class="modal-title text-xl font-semibold text-gray-900">{{ $title }}</h2>
            <button @click="show = false" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <form action="{{ $action }}" method="{{ in_array($method, ['PUT','PATCH','DELETE']) ? 'POST' : $method }}" class="p-6 space-y-4">
            @csrf
            @if(in_array($method, ['PUT','PATCH','DELETE']))
                @method($method)
            @endif

            {{-- Fields provided by caller --}}
            <div class="space-y-4">
                {{ $slot }}
            </div>

            <div class="flex gap-3 justify-end pt-4 border-t border-gray-200">
                <button type="button" @click="show = false" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition font-medium">
                    {{ $cancelText }}
                </button>
                <button type="submit" class="submit-btn px-4 py-2 text-white bg-{{ $submitColor }}-600 rounded-lg hover:bg-{{ $submitColor }}-700 transition font-medium">
                    <i class="fas fa-check mr-2"></i>{{ $submitText }}
                </button>
            </div>
        </form>
    </div>
</x-modal>
