<div class="mb-3">
    <div class="form-check form-{{ $type ?? 'check' }}">
        <input 
            type="{{ $type ?? 'checkbox' }}"
            class="form-check-input @error($name) is-invalid @enderror"
            id="{{ $id ?? $name }}"
            name="{{ $name }}"
            value="{{ $value ?? 1 }}"
            {{ old($name, $checked ?? false) ? 'checked' : '' }}
            {{ $disabled ?? false ? 'disabled' : '' }}
            {{ $attributes }}
        >
        <x-label :name="$name" :label="$label ?? ''" class="form-check-label" />
        
        @error($name)
            <div class="invalid-feedback d-block">
                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
            </div>
        @enderror
    </div>
    
    @if($help_text ?? false)
        <small class="form-text text-muted d-block mt-1 ms-4">{{ $help_text }}</small>
    @endif
</div>
