<div class="mb-3">
    <x-label :name="$name" :label="$label ?? ''" :required="$required ?? false" :help="$help ?? false" />
    
    <textarea 
        class="form-control @error($name) is-invalid @enderror"
        id="{{ $id ?? $name }}"
        name="{{ $name }}"
        rows="{{ $rows ?? 4 }}"
        {{ $disabled ?? false ? 'disabled' : '' }}
        {{ $readonly ?? false ? 'readonly' : '' }}
        {{ $required ?? false ? 'required' : '' }}
        {{ $attributes }}
        @if($placeholder ?? false) placeholder="{{ $placeholder }}" @endif
    >{{ old($name, $value ?? '') }}</textarea>
    
    @error($name)
        <div class="invalid-feedback d-block">
            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
        </div>
    @enderror
    
    @if($help_text ?? false)
        <small class="form-text text-muted d-block mt-1">{{ $help_text }}</small>
    @endif
    
    @if($show_counter ?? false)
        <small class="form-text text-muted d-block mt-1">
            <span class="char-count">0</span>/{{ $max_length ?? 'unlimited' }}
        </small>
    @endif
</div>

@if($show_counter ?? false)
@push('scripts')
<script>
$(document).ready(function() {
    $('#{{ $id ?? $name }}').on('input', function() {
        $(this).siblings('.form-text').find('.char-count').text($(this).val().length);
    });
});
</script>
@endpush
@endif
