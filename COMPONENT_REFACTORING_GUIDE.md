# Component Refactoring Pattern Guide

This document provides the exact patterns to refactor all Blade templates to use the new component system.

## Files Created

### Components (in `resources/views/components/`)
- `admin.blade.php` - Main admin layout wrapper
- `datatable.blade.php` - DataTable component for list views
- `form.blade.php` - Form layout component
- `input.blade.php` - Text input field component
- `textarea.blade.php` - Textarea field component
- `select.blade.php` - Select dropdown component
- `checkbox.blade.php` - Checkbox field component
- `label.blade.php` - Label component

## Updated Pattern

### 1. INDEX VIEWS (List with DataTable)

**Controller - index() method:**
```php
public function index()
{
    $columns = [
        ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
        ['data' => 'description', 'name' => 'description', 'th' => 'Description'],
        ['data' => 'is_active', 'name' => 'is_active', 'searchable' => false, 'th' => 'Status'],
        ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Created'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'th' => 'Actions']
    ];

    return view('admin.resource.index', [
        'title' => 'Resources',
        'page_title' => 'Resources Management',
        'breadcrumb' => [
            ['title' => 'Category'],
            ['title' => 'Resources']
        ],
        'columns' => $columns,
        'url' => route('admin.resource.get_data'),
        'table_id' => 'resource_table',
        'action_button' => '<a href="' . route('admin.resource.create') . '" class="btn btn-sm btn-primary"><i class="fas fa-plus me-2"></i>Add Resource</a>'
    ]);
}
```

**View - resources/views/admin/resource/index.blade.php:**
```blade
<x-datatable 
    :title="$title" 
    :columns="$columns"
    :url="$url"
    table-id="{{ $table_id }}"
    header-title="{{ $page_title }}"
    :action-button="$action_button"
/>
```

### 2. CREATE VIEWS (New Record Form)

**Controller - create() method:**
```php
public function create()
{
    return view('admin.resource.create', [
        'title' => 'Create Resource',
        'page_title' => 'Create Resource',
        'breadcrumb' => [
            ['title' => 'Category'],
            ['title' => 'Resources', 'url' => route('admin.resource.index')],
            ['title' => 'Create']
        ],
        'form_title' => 'Add New Resource',
        'action' => route('admin.resource.store'),
        'method' => 'POST'
    ]);
}
```

**View - resources/views/admin/resource/create.blade.php:**
```blade
<x-form
    :title="$title"
    :action="$action"
    :method="$method"
    :breadcrumb="$breadcrumb"
    form-title="{{ $form_title }}"
>
    <x-input 
        name="name"
        label="Resource Name"
        type="text"
        :required="true"
        placeholder="Enter resource name"
    />

    <x-textarea 
        name="description"
        label="Description"
        :rows="4"
        placeholder="Enter resource description"
    />

    <x-select
        name="category_id"
        label="Category"
        :required="true"
        :options="$categories->pluck('name', 'id')"
    />

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', true)"
        help-text="Enable this to make it available"
    />
</x-form>
```

### 3. EDIT VIEWS (Update Record Form)

**Controller - edit() method:**
```php
public function edit(Resource $resource)
{
    return view('admin.resource.edit', [
        'title' => 'Edit Resource',
        'page_title' => 'Edit Resource',
        'breadcrumb' => [
            ['title' => 'Category'],
            ['title' => 'Resources', 'url' => route('admin.resource.index')],
            ['title' => 'Edit']
        ],
        'form_title' => 'Edit Resource',
        'action' => route('admin.resource.update', $resource),
        'method' => 'PUT',
        'resource' => $resource,
        'categories' => Category::all() // if needed for select
    ]);
}
```

**View - resources/views/admin/resource/edit.blade.php:**
```blade
<x-form
    :title="$title"
    :action="$action"
    :method="$method"
    :breadcrumb="$breadcrumb"
    form-title="{{ $form_title }}"
    submit-text="Update Resource"
    submit-icon="refresh"
>
    <x-input 
        name="name"
        label="Resource Name"
        type="text"
        :required="true"
        :value="$resource->name"
        placeholder="Enter resource name"
    />

    <x-textarea 
        name="description"
        label="Description"
        :rows="4"
        :value="$resource->description"
        placeholder="Enter resource description"
    />

    <x-select
        name="category_id"
        label="Category"
        :required="true"
        :value="$resource->category_id"
        :options="$categories->pluck('name', 'id')"
    />

    <x-checkbox
        name="is_active"
        label="Active"
        :checked="old('is_active', $resource->is_active)"
        help-text="Enable this to make it available"
    />
</x-form>
```

### 4. SHOW VIEWS (View Record Details)

**Controller - show() method:**
```php
public function show(Resource $resource)
{
    return view('admin.resource.show', [
        'title' => $resource->name,
        'page_title' => 'Resource Details',
        'breadcrumb' => [
            ['title' => 'Category'],
            ['title' => 'Resources', 'url' => route('admin.resource.index')],
            ['title' => $resource->name]
        ],
        'resource' => $resource
    ]);
}
```

**View - resources/views/admin/resource/show.blade.php:**
```blade
<x-admin 
    :title="$title"
    :breadcrumb="$breadcrumb"
>
    <div class="row">
        <div class="col-md-8">
            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h3 mb-0">{{ $resource->name }}</h1>
                    <div class="gap-2 d-flex">
                        <a href="{{ route('admin.resource.edit', $resource) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <a href="{{ route('admin.resource.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3">Information</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th style="width: 30%;">Name:</th>
                                    <td>{{ $resource->name }}</td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <span class="badge {{ $resource->is_active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $resource->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted mb-3">Meta Information</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th style="width: 30%;">Created:</th>
                                    <td>{{ $resource->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated:</th>
                                    <td>{{ $resource->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($resource->description)
                        <div class="mb-3 mt-3">
                            <h5 class="text-muted mb-2">Description</h5>
                            <p>{{ $resource->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin>
```

## Component Props Reference

### x-datatable
- `title` - Page title
- `columns` - Array of column definitions
- `url` - DataTable AJAX URL
- `table-id` - HTML ID for table element
- `header-title` - Display title above table
- `action-button` - HTML button for create/add action

### x-form
- `title` - Page title
- `action` - Form action URL
- `method` - HTTP method (POST, PUT, PATCH)
- `breadcrumb` - Breadcrumb navigation array
- `form-title` - Form heading
- `width` - Bootstrap column width (default: 8)
- `submit-text` - Button text (default: "Submit")
- `submit-icon` - FontAwesome icon name (default: "save")
- `cancel-url` - Cancel button URL
- `show-cancel` - Show cancel button (default: true)

### x-input
- `name` - Field name
- `label` - Field label
- `type` - Input type (text, email, number, etc.)
- `required` - Is field required
- `placeholder` - Placeholder text
- `value` - Current value
- `readonly` - Is field readonly
- `disabled` - Is field disabled
- `help-text` - Help text below field
- `help` - Tooltip text

### x-textarea
- `name` - Field name
- `label` - Field label
- `required` - Is field required
- `rows` - Number of rows (default: 4)
- `placeholder` - Placeholder text
- `value` - Current value
- `readonly` - Is field readonly
- `show-counter` - Show character counter

### x-select
- `name` - Field name
- `label` - Field label
- `required` - Is field required
- `multiple` - Multiple selection
- `options` - Array of options (key => label)
- `placeholder` - Placeholder text
- `value` - Current value

### x-checkbox
- `name` - Field name
- `label` - Field label
- `value` - Checkbox value (default: 1)
- `checked` - Is checked
- `type` - "checkbox" or "radio" (default: "checkbox")
- `help-text` - Help text

### x-label
- `name` - Field name (used as ID)
- `label` - Label text
- `required` - Show required indicator
- `help` - Tooltip help text

## Resources That Need Updating

### Core Resources (8)
- [ ] Colors (index, create, edit, show) - PARTIALLY DONE
- [ ] Sizes (index, create, edit, show)
- [ ] Units (index, create, edit, show)
- [ ] Categories (index, create, edit, show)
- [ ] SubCategories (index, create, edit, show)
- [ ] Products (index, create, edit, show)
- [ ] Sellers (index, create, edit, show)
- [ ] CmsSettings (index, edit)

### Existing Resources (5+)
- [ ] Users (index, create, edit, show)
- [ ] Orders (index, create, edit, show)
- [ ] Menus (index, create, edit, show)
- [ ] Permissions (index, edit)
- [ ] Any other existing admin resources

## Quick Update Steps

1. **Controller** - Add breadcrumb, columns, form config to view data
2. **Index View** - Replace with `<x-datatable />`
3. **Create View** - Replace with `<x-form>` containing field components
4. **Edit View** - Same as create but with :method="PUT"
5. **Show View** - Replace with `<x-admin>` layout with detail table

## Testing Checklist

- [ ] All index pages display DataTable correctly
- [ ] All create pages show form with validation
- [ ] All edit pages pre-populate values
- [ ] All show pages display details
- [ ] All breadcrumbs display correctly
- [ ] Session messages display (success, error, warning)
- [ ] Form errors display with icons
- [ ] Help text displays on fields
- [ ] Required asterisks show
- [ ] Action buttons work (create, edit, delete)
