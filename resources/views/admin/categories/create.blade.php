<x-form
    :action="route('admin.categories.store')"
    method="POST"
    :breadcrumb="$breadcrumb ?? [['title' => 'Categories', 'url' => route('admin.categories.index')], ['title' => 'Create']]"
    form-title="Create Category"
>
    <x-input 
        name="name"
        label="Category Name"
        type="text"
        :required="true"
    />

    <x-textarea
        name="description"
        label="Description"
        rows="4"
    />

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', true)"
        help-text="Enable this category to make it available"
    />
</x-form>
