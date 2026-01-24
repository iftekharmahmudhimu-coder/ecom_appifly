@props(['title' => 'Data Table', 'search' => true])

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        {{ $slot }}
    </div>
</div>
