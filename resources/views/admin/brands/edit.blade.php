<x-form
    :title="$title"
    :action="$action"
    :method="$method"
    :breadcrumb="$breadcrumb"
    form-title="{{ $form_title }}"
    submit-text="Update Brand"
    submit-icon="refresh"
>
    <x-input 
        name="name"
        label="Brand Name"
        type="text"
        :required="true"
        :value="$brand->name"
        placeholder="Enter brand name"
    />

    <x-input 
        name="slug"
        label="Slug"
        type="text"
        :readonly="true"
        :value="$brand->slug"
        help-text="Auto-generated from name"
    />

    <x-textarea 
        name="description"
        label="Description"
        :rows="4"
        :value="$brand->description"
        placeholder="Enter brand description"
    />

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', $brand->is_active)"
        help-text="Enable this brand to make it available"
    />
</x-form>
@endsection
