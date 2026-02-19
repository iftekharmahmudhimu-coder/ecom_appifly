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

$modalColorStyles = [
    'primary' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-600', 'btn' => 'bg-indigo-600 hover:bg-indigo-700'],
    'indigo' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-600', 'btn' => 'bg-indigo-600 hover:bg-indigo-700'],
    'blue' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600', 'btn' => 'bg-blue-600 hover:bg-blue-700'],
    'green' => ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'btn' => 'bg-green-600 hover:bg-green-700'],
    'red' => ['bg' => 'bg-red-100', 'text' => 'text-red-600', 'btn' => 'bg-red-600 hover:bg-red-700'],
    'yellow' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-600', 'btn' => 'bg-yellow-600 hover:bg-yellow-700'],
    'amber' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-600', 'btn' => 'bg-amber-600 hover:bg-amber-700'],
    'orange' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600', 'btn' => 'bg-orange-600 hover:bg-orange-700'],
    'purple' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'btn' => 'bg-purple-600 hover:bg-purple-700'],
    'pink' => ['bg' => 'bg-pink-100', 'text' => 'text-pink-600', 'btn' => 'bg-pink-600 hover:bg-pink-700'],
    'slate' => ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'btn' => 'bg-slate-600 hover:bg-slate-700'],
    'gray' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'btn' => 'bg-gray-600 hover:bg-gray-700'],
];
$modalColor = $modalColorStyles[$submitColor] ?? $modalColorStyles['indigo'];
@endphp

<x-modal :name="$name" :show="false" :max-width="$maxWidth">
    <div class="bg-white rounded-lg shadow-lg">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-full {{ $modalColor['bg'] }}">
                    <i class="fas fa-{{ $icon }} {{ $modalColor['text'] }}"></i>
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
                <button type="submit" class="px-4 py-2 text-white rounded-lg transition font-medium {{ $modalColor['btn'] }}">
                    <i class="fas fa-check mr-2"></i>{{ $submitText }}
                </button>
            </div>
        </form>
    </div>
</x-modal>
