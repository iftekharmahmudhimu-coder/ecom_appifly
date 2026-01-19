@props(['title' => 'Data Table', 'search' => true])

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
        @if($search)
            <div class="flex items-center gap-2 px-3 py-2 bg-gray-100 rounded-lg">
                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" id="tableSearch" placeholder="Search..." class="bg-gray-100 border-none outline-none text-sm w-40">
            </div>
        @endif
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        {{ $slot }}
    </div>
</div>
