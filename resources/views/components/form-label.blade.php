@props([
    'for' => null,
    'required' => false,
    'hint' => null,
])

<label for="{{ $for }}" class="block text-sm font-medium text-gray-900 mb-2">
    {{ $slot }}
    @if ($required)
        <span class="text-red-500 ml-1">*</span>
    @endif
    @if ($hint)
        <span class="block text-xs text-gray-500 font-normal mt-1">{{ $hint }}</span>
    @endif
</label>
