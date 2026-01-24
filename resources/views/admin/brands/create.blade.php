<x-form
    :title="$title"
    :action="$action"
    :method="$method"
    :breadcrumb="$breadcrumb"
    form-title="{{ $form_title }}"
>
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

