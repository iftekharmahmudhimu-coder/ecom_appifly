<x-form
    :action="route('admin.units.store')"
    method="POST"
    :breadcrumb="$breadcrumb ?? [['title' => 'Units', 'url' => route('admin.units.index')], ['title' => 'Create']]"
    form-title="Create Unit"
>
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
