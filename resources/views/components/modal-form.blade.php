@props([
    'name' => 'form-modal',
    'title' => 'Modal Form',
    'action' => '#',
    'method' => 'POST',
    'submitText' => 'Submit',
    'cancelText' => 'Cancel',
    'maxWidth' => 'md',
    'submitColor' => 'blue',
    'icon' => 'edit'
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

<x-modal :name="$name" :show="false" :max-width="$maxWidth">
    <div class="bg-white rounded-lg shadow-lg">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-full bg-{{ $submitColor }}-100">
                    <i class="fas fa-{{ $icon }} text-{{ $submitColor }}-600"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-900">{{ $title }}</h2>
            </div>
            <button @click="show = false" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="{{ $action }}" method="{{ in_array($method, ['PUT', 'PATCH', 'DELETE']) ? 'POST' : $method }}" class="p-6 space-y-4">
            @csrf
            @if(in_array($method, ['PUT', 'PATCH', 'DELETE']))
                @method($method)
            @endif

            <!-- Form Content Slot -->
            <div class="space-y-4">
                {{ $slot }}
            </div>

            <!-- Modal Footer -->
            <div class="flex gap-3 justify-end pt-4 border-t border-gray-200">
                <button type="button" @click="show = false" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition font-medium">
                    {{ $cancelText }}
                </button>
                <button type="submit" class="px-4 py-2 text-white bg-{{ $submitColor }}-600 rounded-lg hover:bg-{{ $submitColor }}-700 transition font-medium">
                    <i class="fas fa-check mr-2"></i>{{ $submitText }}
                </button>
            </div>
        </form>
    </div>
</x-modal>
