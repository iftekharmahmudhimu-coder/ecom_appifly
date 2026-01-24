<div class="space-y-2">
    <x-label :name="$name" :label="$label ?? ''" :required="$required ?? false" :help="$help ?? false" />
    
    <textarea 
        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition @error($name) border-red-500 @enderror"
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
        <div class="text-red-600 text-sm flex items-center gap-1">
            <i class="fas fa-exclamation-circle"></i>{{ $message }}
        </div>
    @enderror
    
    @if($help_text ?? false)
        <small class="text-gray-500 text-sm block">{{ $help_text }}</small>
    @endif
    
    @if($show_counter ?? false)
        <small class="text-gray-500 text-sm block">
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
