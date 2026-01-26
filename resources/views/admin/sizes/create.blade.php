<x-form
    :action="route('admin.sizes.store')"
    method="POST"
    :breadcrumb="$breadcrumb ?? [['title' => 'Sizes', 'url' => route('admin.sizes.index')], ['title' => 'Create']]"
    form-title="Create Size"
>
    <div class="flex justify-end mb-4">
        <button type="button"
                @click="$dispatch('open-modal', 'size-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'size-modal'}))"
                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
            <i class="fas fa-plus mr-2"></i>Add Size
        </button>
    </div>

    <x-input 
        name="name"
        label="Size Name"
        type="text"
        :required="true"
        placeholder="e.g., Small, Medium, Large"
    />

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', true)"
        help-text="Enable this size to make it available"
    />

</x-form>

<!-- Modal is now provided on the index page via x-dynamic-modal -->
