<x-form
    :action="route('admin.colors.update', $color)"
    method="PUT"
    :breadcrumb="$breadcrumb ?? [['title' => 'Colors', 'url' => route('admin.colors.index')], ['title' => 'Edit']]"
    form-title="Edit Color"
>
    <x-input 
        name="name"
        label="Color Name"
        type="text"
        :required="true"
        :value="old('name', $color->name)"
    />

    <div class="mb-3">
        <x-label name="hex_code" label="Hex Code" :required="true" />
        <div class="input-group">
            <input type="color" class="form-control form-control-color @error('hex_code') is-invalid @enderror" 
                   id="hex_code" name="hex_code" value="{{ old('hex_code', $color->hex_code) }}" required>
            <input type="text" class="form-control @error('hex_code') is-invalid @enderror" 
                   id="hex_code_text" name="hex_code_text" placeholder="#000000" 
                   value="{{ old('hex_code', $color->hex_code) }}" required>
        </div>
        @error('hex_code')
            <div class="invalid-feedback d-block"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
        @enderror
    </div>

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', $color->is_active)"
        help-text="Enable this color to make it available"
    />
</x-form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const hex = document.getElementById('hex_code');
    const hexText = document.getElementById('hex_code_text');
    if (hex && hexText) {
        hex.addEventListener('change', function() { hexText.value = this.value; });
        hexText.addEventListener('change', function() { hex.value = this.value; });
    }
});
</script>
@endpush
