@props([
    'items' => [],
])

@if (count($items) > 0)
    <nav class="mb-6 flex items-center space-x-2 text-sm">
        @foreach ($items as $index => $item)
            @if ($index < count($items) - 1)
                @if (isset($item['url']))
                    <a href="{{ $item['url'] }}" class="text-indigo-600 hover:text-indigo-700 font-medium transition">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="text-gray-600 font-medium">{{ $item['label'] }}</span>
                @endif
                <span class="text-gray-300">/</span>
            @else
                <span class="text-gray-700 font-medium">{{ $item['label'] }}</span>
            @endif
        @endforeach
    </nav>
@endif
