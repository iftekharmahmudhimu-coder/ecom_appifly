# Modal Component Documentation

## Overview
A comprehensive modal system has been implemented throughout the project for forms with 4 or fewer input fields. This system includes both generic and specialized modal components.

## Components Created

### 1. Generic Modal Form Component
**File:** `resources/views/components/modal-form.blade.php`

A reusable modal component for any form with 4 or fewer fields.

**Usage:**
```blade
<x-modal-form 
    name="my-modal"
    title="Create Item"
    action="{{ route('items.store') }}"
    method="POST"
    submitText="Save"
    submitColor="blue"
    icon="plus"
    maxWidth="md"
>
    <x-input name="field_name" label="Field Label" :required="true" />
    <x-checkbox name="is_active" label="Active" />
</x-modal-form>
```

**Props:**
- `name`: Unique modal identifier (used to open/close)
- `title`: Modal header title
- `action`: Form action URL
- `method`: HTTP method (POST, PUT, PATCH, DELETE)
- `submitText`: Submit button text (default: "Submit")
- `cancelText`: Cancel button text (default: "Cancel")
- `submitColor`: Tailwind color (blue, green, purple, red, indigo)
- `icon`: FontAwesome icon name
- `maxWidth`: Modal width (sm, md, lg, xl, 2xl)

---

## Specialized Modal Components

### 2. Unit Modal
**File:** `resources/views/components/modals/unit-modal.blade.php`
**Fields:** Name, Active
**Color:** Blue with ruler icon

### 3. Size Modal
**File:** `resources/views/components/modals/size-modal.blade.php`
**Fields:** Name, Active
**Color:** Green with expand icon

### 4. Color Modal
**File:** `resources/views/components/modals/color-modal.blade.php`
**Fields:** Name, Hex Code (with color picker), Active
**Color:** Purple with palette icon
**Features:** Synced color and text input

### 5. Brand Modal
**File:** `resources/views/components/modals/brand-modal.blade.php`
**Fields:** Name, Active
**Color:** Indigo with tag icon

---

## How to Open Modals

Modals are opened using Alpine.js `$dispatch`:

```blade
<!-- Trigger Button -->
<button type="button" @click="$dispatch('open-modal', 'unit-modal')" class="btn btn-primary">
    <i class="fas fa-plus mr-2"></i>Create Unit
</button>

<!-- Modal Component -->
<x-modals.unit-modal :action="route('admin.units.store')" method="POST" />
```

---

## Updated Views

### Forms with ≤4 Input Fields Now Include Modals:

1. **Units** (`resources/views/admin/units/create.blade.php`)
   - Shows both modal trigger and direct form
   - Fields: name, active

2. **Sizes** (`resources/views/admin/sizes/create.blade.php`)
   - Shows both modal trigger and direct form
   - Fields: name, active

3. **Colors** (`resources/views/admin/colors/create.blade.php`)
   - Shows both modal trigger and direct form
   - Fields: name, hex_code, active
   - Color picker integration

4. **Brands** (`resources/views/admin/brands/create.blade.php`)
   - Shows modal for quick entry (name + active)
   - Full form for complete entry (+ description, slug)
   - Flexible approach for extended forms

---

## Creating New Modals

### For Simple Forms (Name + Active):

```blade
<!-- File: resources/views/components/modals/item-modal.blade.php -->
@props([
    'title' => 'Create Item',
    'action' => '#',
    'method' => 'POST',
])

<x-modal name="item-modal" :show="false" max-width="md">
    <div class="bg-white rounded-lg shadow-lg">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-full bg-blue-100">
                    <i class="fas fa-icon-name text-blue-600"></i>
                </div>
                <h2 class="text-xl font-semibold text-gray-900">{{ $title }}</h2>
            </div>
            <button @click="show = false" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="{{ $action }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div class="space-y-4">
                {{ $slot }}
                
                @if(!$slot)
                    <x-input 
                        name="name"
                        label="Item Name"
                        type="text"
                        :required="true"
                        placeholder="Enter item name"
                    />

                    <x-checkbox
                        name="is_active"
                        label="Active"
                        :checked="old('is_active', true)"
                        help-text="Enable this item to make it available"
                    />
                @endif
            </div>

            <!-- Modal Footer -->
            <div class="flex gap-3 justify-end pt-4 border-t border-gray-200">
                <button type="button" @click="show = false" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition font-medium">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition font-medium">
                    <i class="fas fa-check mr-2"></i>Save Item
                </button>
            </div>
        </form>
    </div>
</x-modal>
```

### For Complex Forms:

Use the slot feature to customize fields:

```blade
<x-modals.item-modal :action="route('items.store')" method="POST">
    <x-input name="code" label="Item Code" :required="true" />
    <x-input name="name" label="Item Name" :required="true" />
    <x-select name="category_id" label="Category" :options="$categories" :required="true" />
    <x-checkbox name="is_active" label="Active" />
</x-modals.item-modal>
```

---

## Best Practices

1. **Keep Modal Forms Simple**: Use modals for ≤4 input fields
2. **Use Meaningful Icons**: Choose FontAwesome icons that represent the action
3. **Consistent Styling**: Use Tailwind color scheme (blue, green, purple, indigo, etc.)
4. **Slot Flexibility**: Modals support custom content via slots
5. **Validation**: Laravel validation works normally within modals
6. **Redirect**: After form submission, standard Laravel redirects apply

---

## JavaScript Integration

Modal open/close is handled by Alpine.js:

```javascript
// Open modal
@click="$dispatch('open-modal', 'modal-name')"

// Close modal (automatic)
// - Click X button
// - Click Cancel button
// - Press Escape key
// - Submit form (redirects)
```

---

## Example Implementation in Index

```blade
<!-- resources/views/admin/items/index.blade.php -->
<x-admin-layout>
    <!-- ... breadcrumb and header ... -->
    
    <!-- Modal Trigger Buttons -->
    <div class="mb-6 flex gap-3">
        <button @click="$dispatch('open-modal', 'item-modal')" 
                class="px-4 py-2 bg-blue-600 text-white rounded-lg">
            <i class="fas fa-plus mr-2"></i>Create Item
        </button>
    </div>

    <!-- DataTable -->
    <x-admin-datatable title="Items">
        <!-- table content -->
    </x-admin-datatable>

    <!-- Modal Component -->
    <x-modals.item-modal :action="route('admin.items.store')" method="POST" />
</x-admin-layout>
```

---

## Troubleshooting

### Modal not opening?
- Check modal name matches dispatch event: `'unit-modal'` vs `unit-modal`
- Ensure Alpine.js is loaded
- Check browser console for errors

### Form not submitting?
- Verify CSRF token is included
- Check form action URL
- Validate required fields
- Check browser console for validation errors

### Styling issues?
- Ensure Tailwind CSS is compiled
- Check color names are valid (blue, green, purple, indigo, red)
- Verify FontAwesome is loaded for icons

---

## File Locations

```
resources/views/components/
├── modal-form.blade.php                 # Generic modal form
└── modals/
    ├── unit-modal.blade.php             # Unit create modal
    ├── size-modal.blade.php             # Size create modal
    ├── color-modal.blade.php            # Color create modal
    └── brand-modal.blade.php            # Brand create modal

resources/views/admin/
├── units/create.blade.php               # Updated with modal
├── sizes/create.blade.php               # Updated with modal
├── colors/create.blade.php              # Updated with modal
└── brands/create.blade.php              # Updated with modal
```

---

## Next Steps

1. Add modal trigger buttons to all index pages
2. Create modals for other ≤4 field forms
3. Add edit modals for quick inline updates
4. Implement delete confirmation modals
5. Add search/filter modals

---

**Last Updated:** January 26, 2026
**Version:** 1.0
