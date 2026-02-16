<x-admin-layout>
    <x-breadcrumb :items="array_merge(
        [['label' => 'Dashboard', 'url' => route('dashboard')]],
        collect($breadcrumb ?? [])->map(fn($item) => ['label' => $item['title'] ?? $item, 'url' => $item['url'] ?? null])->toArray()
    )" />

    <!-- Alert Component -->
    <x-alert />

    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? $title }}</h1>
        </div>
        <div class="flex gap-3">
            <button type="button"
                    data-modal-trigger="category-modal"
                    @click="$dispatch('open-modal', 'category-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'category-modal'}))"
                    class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Add Category
            </button>
            {!! $action_button ?? '' !!}
        </div>
    </div>

    <x-admin-datatable title="{{ $title ?? 'List' }}" :id="$table_id"
        data-url="{{ $url }}"
        :data-columns="json_encode($columns)"
        :data-order="json_encode($order ?? [[0, 'desc']])"
    >
        <thead class="bg-gray-50">
            <tr>
                @foreach($columns as $column)
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                        {{ $column['th'] ?? ucfirst($column['data'] ?? '') }}
                    </th>
                @endforeach
            </tr>
        </thead>
    </x-admin-datatable>

    <!-- Dynamic Modal Component (fields supplied here) -->
    <x-dynamic-modal name="category-modal" title="Add Category" :action="route('admin.categories.store')" method="POST" submitText="Add Category" submitColor="amber"
                      :storeRoute="route('admin.categories.store')" :updateRouteBase="route('admin.categories.index')">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST">
        
        <x-input 
            name="name"
            label="Category Name"
            type="text"
            :required="true"
            placeholder="Enter category name"
            :value="old('name')"
        />

        <x-textarea 
            name="description"
            label="Description"
            :rows="4"
            placeholder="Enter category description"
            :value="old('description')"
        />

        <x-checkbox
            name="is_active"
            label="Active"
            :checked="old('is_active', true)"
            help-text="Enable this category to make it available"
        />
    </x-dynamic-modal>

</x-admin-layout>

@push('styles')
@endpush

<script>
let editingCategoryId = null;

// Edit function
window.editCategory = function(categoryId) {
    editingCategoryId = categoryId;
    const modal = $('[data-modal-edit="category-modal"]');
    const form = modal.find('form');
    const updateRouteBase = modal.data('updateRouteBase');
    
    fetch(updateRouteBase + '/' + categoryId + '/edit', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch category data');
            return response.json();
        })
        .then(data => {
            $('input[name="name"]').val(data.name || '');
            $('textarea[name="description"]').val(data.description || '');
            $('input[name="is_active"]').prop('checked', data.is_active ? true : false);

            if (modal.length) {
                modal.find('.modal-title').text('Edit Category');
                modal.find('.submit-btn').text('Update Category');

                // Update form action and method to update route
                const updateUrl = updateRouteBase + '/' + categoryId;
                form.attr('action', updateUrl);
                $('#form-method').val('PUT');
            }

            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'category-modal' }));
        })
        .catch(error => {
            console.error('Error fetching category:', error);
            alert('Failed to load category data');
        });
};

// Delete function
window.deleteCategory = function(categoryId, btn = null) {
    if (!confirm('Are you sure you want to delete this category? This action cannot be undone.')) {
        return;
    }

    const $deleteBtn = btn ? $(btn) : $();
    $deleteBtn.prop('disabled', true);

    fetch(`{{ route('admin.categories.index') }}/${categoryId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('Delete failed');
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert(data.message);
            const $table = $('#categories_table');
            if ($table.length && $.fn.DataTable.isDataTable($table)) {
                $table.DataTable().ajax.reload();
            }
        } else {
            alert('Error: ' + (data.message || 'Failed to delete'));
            $deleteBtn.prop('disabled', false);
        }
    })
    .catch(error => {
        console.error('Error deleting category:', error);
        alert('Failed to delete category');
        $deleteBtn.prop('disabled', false);
    });
};

$(document).ready(function() {
    // Reset form when opening add modal
    $(document).on('click', 'button[type="button"][data-modal-trigger="category-modal"]', function() {
        editingCategoryId = null;
        
        // Reset form fields
        $('input[name="name"]').val('');
        $('textarea[name="description"]').val('');
        $('input[name="is_active"]').prop('checked', true);

        // Reset modal title and button
        const modal = $('[data-modal-edit="category-modal"]');
        modal.find('.modal-title').text('Add Category');
        modal.find('.submit-btn').text('Add Category');

        // Reset form action and method to store route
        const form = modal.find('form');
        const storeRoute = modal.data('storeRoute');
        form.attr('action', storeRoute);
        $('#form-method').val('POST');
    });

    // Form submission handler - regular form submission
    $(document).on('submit', '[data-modal-edit="category-modal"] form', function(e) {
        // Allow normal form submission
        editingCategoryId = null;

        // Reset modal title and button for next use
        const modal = $('[data-modal-edit="category-modal"]');
        modal.find('.modal-title').text('Add Category');
        modal.find('.submit-btn').text('Add Category');
    });
});
</script>
