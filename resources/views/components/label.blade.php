<label for="{{ $name ?? '' }}" class="block text-sm font-medium text-gray-700">
    <div class="flex items-center gap-2">
        <span>{{ $label ?? ucfirst($name ?? '') }}</span>
        @if($required ?? false)
            <span class="text-red-500 font-bold">*</span>
        @endif
        @if($help ?? false)
            <span class="inline-flex items-center justify-center w-4 h-4 text-xs bg-blue-100 text-blue-600 rounded-full cursor-help" title="{{ $help }}">
                <i class="fas fa-question-circle text-xs"></i>
            </span>
        @endif
    </div>
</label>
