<x-form
    :title="$title"
    :action="$action"
    :method="$method"
    :breadcrumb="$breadcrumb"
    form-title="{{ $form_title }}"
>
    <div class="flex justify-end mb-4">
        <button type="button"
                @click="$dispatch('open-modal', 'brand-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'brand-modal'}))"
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
            <i class="fas fa-plus mr-2"></i>Add Brand
        </button>
    </div>

    <x-input 
        name="name"
        label="Brand Name"
        type="text"
        :required="true"
        placeholder="Enter brand name"
    />

    <x-textarea 
        name="description"
        label="Description"
        :rows="4"
        placeholder="Enter brand description"
    />

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', true)"
        help-text="Enable this brand to make it available"
    />

</x-form>

<!-- Modal is now provided on the index page via x-dynamic-modal -->