<x-form
    :action="route('admin.units.update', $unit)"
    method="PUT"
    :breadcrumb="$breadcrumb ?? [['title' => 'Units', 'url' => route('admin.units.index')], ['title' => 'Edit']]"
    form-title="Edit Unit"
>
    <x-input 
        name="name"
        label="Unit Name"
        type="text"
        :required="true"
        :value="old('name', $unit->name)"
    />

    <x-input 
        name="slug"
        label="Slug"
        type="text"
        :value="$unit->slug"
        readonly
        disabled
    />

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', $unit->is_active)"
        help-text="Enable this unit to make it available"
    />
</x-form>
