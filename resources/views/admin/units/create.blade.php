<x-form
    :action="route('admin.units.store')"
    method="POST"
    :breadcrumb="$breadcrumb ?? [['title' => 'Units', 'url' => route('admin.units.index')], ['title' => 'Create']]"
    form-title="Create Unit"
>
    <div class="flex justify-end mb-4">
        <button type="button"
                @click="$dispatch('open-modal', 'unit-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'unit-modal'}))"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
            <i class="fas fa-plus mr-2"></i>Add Unit
        </button>
    </div>

    <x-input 
        name="name"
        label="Unit Name"
        type="text"
        :required="true"
        placeholder="e.g., kg, liter, meter"
    />

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', true)"
        help-text="Enable this unit to make it available"
    />

</x-form>

<!-- Modal is now provided on the index page via x-dynamic-modal -->
