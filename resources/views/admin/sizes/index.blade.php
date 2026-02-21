<x-admin-layout>
    <x-breadcrumb :items="array_merge(
        [['label' => 'Dashboard', 'url' => route('dashboard')]],
        collect($breadcrumb ?? [])->map(fn($item) => ['label' => $item['title'] ?? $item, 'url' => $item['url'] ?? null])->toArray()
    )" />

    <!-- Page Header with Action Buttons -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? $title }}</h1>
        </div>
        <div class="flex gap-3">
            <!-- Modal Trigger Button -->
            <button type="button" 
                    data-modal-trigger="size-modal"
                    @click="$dispatch('open-modal', 'size-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'size-modal'}))"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Add Size
            </button>
            <!-- Regular Create Button -->
            {!! $action_button ?? '' !!}
        </div>
    </div>

    <x-datatable title="{{ $title ?? 'List' }}" :id="$table_id"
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
    </x-datatable>

    <!-- Dynamic Modal Component (fields supplied here) -->
    <x-dynamic-modal name="size-modal" title="Add Size" :action="route('admin.sizes.store')" method="POST" submitText="Add Size" submitColor="green"
                      :storeRoute="route('admin.sizes.store')" :updateRouteBase="route('admin.sizes.index')">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST">
        
        <x-input 
            name="name"
            label="Size Name"
            type="text"
            :required="true"
            placeholder="e.g., Small, Medium, Large"
            :value="old('name')"
        />

        <x-checkbox
            name="is_active"
            label="Active"
            :checked="old('is_active', true)"
            help-text="Enable this size to make it available"
        />
    </x-dynamic-modal>

</x-admin-layout>

@push('styles')
@endpush

<script>
let editingSizeId = null;

// Edit function - defined globally and outside ready
window.editSize = function(sizeId) {
    editingSizeId = sizeId;
    const modal = $('[data-modal-edit="size-modal"]');
    const form = modal.find('form');
    const updateRouteBase = modal.data('updateRouteBase');
    
    fetch(updateRouteBase + '/' + sizeId + '/edit', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch size data');
            return response.json();
        })
        .then(data => {
            $('input[name="name"]').val(data.name || '');
            $('input[name="is_active"]').prop('checked', data.is_active ? true : false);

            modal.find('.modal-title').text('Edit Size');
            modal.find('.submit-btn').text('Update Size');

            // Update form action and method to update route
            const updateUrl = updateRouteBase + '/' + sizeId;
            form.attr('action', updateUrl);
            $('#form-method').val('PUT');

            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'size-modal' }));
        })
        .catch(error => {
            console.error('Error fetching size:', error);
            alert('Failed to load size data');
        });
};

// Delete function - defined globally and outside ready
window.deleteSize = function(sizeId, btn = null) {
    if (!confirm('Are you sure you want to delete this size? This action cannot be undone.')) {
        return;
    }

    const $deleteBtn = btn ? $(btn) : $();
    $deleteBtn.prop('disabled', true);

    const deleteUrl = @json(route('admin.sizes.destroy', ['size' => '__ID__'])).replace('__ID__', sizeId);
    fetch(deleteUrl, {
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
            const $table = $('#sizes_table');
            if ($table.length && $.fn.DataTable.isDataTable($table)) {
                $table.DataTable().ajax.reload();
            }
        } else {
            alert('Error: ' + (data.message || 'Failed to delete'));
            $deleteBtn.prop('disabled', false);
        }
    })
    .catch(error => {
        console.error('Error deleting size:', error);
        alert('Failed to delete size');
        $deleteBtn.prop('disabled', false);
    });
};

$(document).ready(function() {
    // Reset form when opening add modal
    $(document).on('click', 'button[type="button"][data-modal-trigger="size-modal"]', function() {
        editingSizeId = null;
        
        // Reset form fields
        $('input[name="name"]').val('');
        $('input[name="is_active"]').prop('checked', true);

        // Reset modal title and button
        const modal = $('[data-modal-edit="size-modal"]');
        modal.find('.modal-title').text('Add Size');
        modal.find('.submit-btn').text('Add Size');

        // Reset form action and method to store route
        const form = modal.find('form');
        const storeRoute = modal.data('storeRoute');
        form.attr('action', storeRoute);
        $('#form-method').val('POST');
    });

    // Form submission handler - regular form submission
    $(document).on('submit', '[data-modal-edit="size-modal"] form', function(e) {
        // Allow normal form submission
        editingSizeId = null;

        // Reset modal title and button for next use
        const modal = $('[data-modal-edit="size-modal"]');
        modal.find('.modal-title').text('Add Size');
        modal.find('.submit-btn').text('Add Size');
    });
});
</script>

