<div class="space-y-2">
    <div class="flex items-center gap-3">
        <input 
            type="{{ $type ?? 'checkbox' }}"
            class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-2 focus:ring-indigo-500 @error($name) border-red-500 @enderror"
            id="{{ $id ?? $name }}"
            name="{{ $name }}"
            value="{{ $value ?? 1 }}"
            {{ old($name, $checked ?? false) ? 'checked' : '' }}
            {{ $disabled ?? false ? 'disabled' : '' }}
            {{ $attributes }}
        >
        <label for="{{ $id ?? $name }}" class="text-sm font-medium text-gray-700 cursor-pointer">{{ $label ?? ucfirst($name ?? '') }}</label>
    </div>
    
    @error($name)
        <div class="text-red-600 text-sm flex items-center gap-1 ml-7">
            <i class="fas fa-exclamation-circle"></i>{{ $message }}
        </div>
    @enderror
    
    @if($help_text ?? false)
        <small class="text-gray-500 text-sm block ml-7">{{ $help_text }}</small>
    @endif
</div>
