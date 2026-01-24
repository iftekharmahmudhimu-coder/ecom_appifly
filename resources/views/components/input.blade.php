<div class="mb-3">
    <x-label :name="$name" :label="$label ?? ''" :required="$required ?? false" :help="$help ?? false" />
    
    <input 
        type="{{ $type ?? 'text' }}"
        class="form-control @error($name) is-invalid @enderror"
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
        <div class="invalid-feedback d-block">
            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
        </div>
    @enderror
    
    @if($help_text ?? false)
        <small class="form-text text-muted d-block mt-1">{{ $help_text }}</small>
    @endif
</div>
