<x-form
    :action="route('admin.sizes.update', $size)"
    method="PUT"
    :breadcrumb="$breadcrumb ?? [['title' => 'Sizes', 'url' => route('admin.sizes.index')], ['title' => 'Edit']]"
    form-title="Edit Size"
>
    <x-input 
        name="name"
        label="Size Name"
        type="text"
        :required="true"
        :value="old('name', $size->name)"
    />

    <x-input 
        name="slug"
        label="Slug"
        type="text"
        :value="$size->slug"
        readonly
        disabled
    />

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', $size->is_active)"
        help-text="Enable this size to make it available"
    />
</x-form>
