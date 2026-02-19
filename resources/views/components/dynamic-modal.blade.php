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

    $modalButtonColorClasses = [
        'primary' => 'bg-indigo-600 hover:bg-indigo-700',
        'indigo' => 'bg-indigo-600 hover:bg-indigo-700',
        'blue' => 'bg-blue-600 hover:bg-blue-700',
        'green' => 'bg-green-600 hover:bg-green-700',
        'red' => 'bg-red-600 hover:bg-red-700',
        'yellow' => 'bg-yellow-600 hover:bg-yellow-700',
        'amber' => 'bg-amber-600 hover:bg-amber-700',
        'orange' => 'bg-orange-600 hover:bg-orange-700',
        'purple' => 'bg-purple-600 hover:bg-purple-700',
        'pink' => 'bg-pink-600 hover:bg-pink-700',
        'slate' => 'bg-slate-600 hover:bg-slate-700',
        'gray' => 'bg-gray-600 hover:bg-gray-700',
    ];
    $submitBtnColorClass = $modalButtonColorClasses[$submitColor] ?? $modalButtonColorClasses['indigo'];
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
                <button type="submit" class="submit-btn px-4 py-2 text-white rounded-lg transition font-medium {{ $submitBtnColorClass }}">
                    <i class="fas fa-check mr-2"></i>{{ $submitText }}
                </button>
            </div>
        </form>
    </div>
</x-modal>
