<x-form
    :action="route('admin.sizes.store')"
    method="POST"
    :breadcrumb="$breadcrumb ?? [['title' => 'Sizes', 'url' => route('admin.sizes.index')], ['title' => 'Create']]"
    form-title="Create Size"
>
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
