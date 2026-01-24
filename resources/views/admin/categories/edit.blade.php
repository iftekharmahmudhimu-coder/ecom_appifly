<x-form
    :action="route('admin.categories.update', $category)"
    method="PUT"
    :breadcrumb="$breadcrumb ?? [['title' => 'Categories', 'url' => route('admin.categories.index')], ['title' => 'Edit']]"
    form-title="Edit Category"
>
    <x-input 
        name="name"
        label="Category Name"
        type="text"
        :required="true"
        :value="old('name', $category->name)"
    />

    <x-input 
        name="slug"
        label="Slug"
        type="text"
        :value="$category->slug"
        readonly
        disabled
    />

    <x-textarea
        name="description"
        label="Description"
        rows="4"
        :value="old('description', $category->description)"
    />

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', $category->is_active)"
        help-text="Enable this category to make it available"
    />
</x-form>
