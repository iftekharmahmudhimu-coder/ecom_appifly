@props(['title', 'value', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'trend' => null, 'bgColor' => 'bg-indigo-50'])

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition">
    <div class="flex items-start justify-between">
        <div class="flex-1">
            <p class="text-sm text-gray-600 font-medium">{{ $title }}</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $value }}</p>
            
            @if($trend)
                <div class="flex items-center gap-2 mt-2">
                    @if($trend > 0)
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12 13a1 1 0 100-2H8.414l3.293-3.293a1 1 0 10-1.414-1.414L5 9.586V7a1 1 0 100-2h8a1 1 0 011 1v8z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm text-green-600 font-medium">+{{ $trend }}%</span>
                    @else
                        <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8 7a1 1 0 100 2h3.586L8.293 12.293a1 1 0 101.414 1.414L13 10.414V14a1 1 0 102 0V6a1 1 0 00-1-1H8z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm text-red-600 font-medium">{{ $trend }}%</span>
                    @endif
                    <span class="text-xs text-gray-600">vs last month</span>
                </div>
            @endif
        </div>
        
        <div class="{{ $bgColor }} p-3 rounded-lg">
            <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="{{ $icon }}" />
            </svg>
        </div>
    </div>
</div>
