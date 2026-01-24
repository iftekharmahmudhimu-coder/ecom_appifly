<div class="space-y-2">
    <x-label :name="$name" :label="$label ?? ''" :required="$required ?? false" :help="$help ?? false" />
    
    <input 
        type="{{ $type ?? 'text' }}"
        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition @error($name) border-red-500 @enderror"
        id="{{ $id ?? $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value ?? '') }}"
        {{ $disabled ?? false ? 'disabled' : '' }}
        {{ $readonly ?? false ? 'readonly' : '' }}
        {{ $required ?? false ? 'required' : '' }}
        {{ $attributes }}
        @if($placeholder ?? false) placeholder="{{ $placeholder }}" @endif
        @if($min ?? false) min="{{ $min }}" @endif
        @if($max ?? false) max="{{ $max }}" @endif
        @if($step ?? false) step="{{ $step }}" @endif
    >
    
    @error($name)
        <div class="text-red-600 text-sm flex items-center gap-1">
            <i class="fas fa-exclamation-circle"></i>{{ $message }}
        </div>
    @enderror
    
    @if($help_text ?? false)
        <small class="text-gray-500 text-sm block">{{ $help_text }}</small>
    @endif
</div>
