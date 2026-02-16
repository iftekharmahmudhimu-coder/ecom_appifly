<x-form
    :action="route('admin.colors.store')"
    method="POST"
    :breadcrumb="$breadcrumb ?? [['title' => 'Colors', 'url' => route('admin.colors.index')], ['title' => 'Create']]"
    form-title="Create Color"
>
    <x-input 
        name="name"
        label="Color Name"
        type="text"
        :required="true"
        placeholder="Enter color name"
        :value="old('name')"
    />

    <div class="mb-3">
        <x-label name="hex_code" label="Hex Code" :required="true" />
        <div class="flex gap-2">
            <input type="color" class="w-12 h-10 rounded border border-gray-300 @error('hex_code') border-red-500 @enderror" 
                   id="hex_code" name="hex_code" value="{{ old('hex_code', '#000000') }}" required>
            <input type="text" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500 @error('hex_code') border-red-500 @enderror" 
                   id="hex_code_text" placeholder="#000000" 
                   value="{{ old('hex_code', '#000000') }}" required>
        </div>
        @error('hex_code')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', true)"
        help-text="Enable this color to make it available"
    />
</x-form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const hex = document.getElementById('hex_code');
    const hexText = document.getElementById('hex_code_text');

    if (!hex || !hexText) {
        return;
    }

    hex.addEventListener('input', function () {
        hexText.value = this.value;
    });

    hexText.addEventListener('input', function () {
        if (/^#[0-9A-F]{6}$/i.test(this.value)) {
            hex.value = this.value;
        }
    });
});
</script>
@endpush
