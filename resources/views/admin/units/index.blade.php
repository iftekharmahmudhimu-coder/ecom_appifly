<x-admin-layout>
    <x-breadcrumb :items="array_merge(
        [['label' => 'Dashboard', 'url' => route('dashboard')]],
        collect($breadcrumb ?? [])->map(fn($item) => ['label' => $item['title'] ?? $item, 'url' => $item['url'] ?? null])->toArray()
    )" />

    <!-- Alert Component -->
    <x-alert />

    <!-- Page Header with Action Buttons -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? $title }}</h1>
        </div>
        <div class="flex gap-3">
            <!-- Modal Trigger Button -->
            <button type="button" 
                    data-modal-trigger="unit-modal"
                    @click="$dispatch('open-modal', 'unit-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'unit-modal'}))"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Add Unit
            </button>
            <!-- Regular Create Button -->
            {{-- {!! $action_button ?? '' !!} --}}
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
    <x-dynamic-modal name="unit-modal" title="Add Unit" :action="route('admin.units.store')" method="POST" submitText="Add Unit" submitColor="blue"
                      :storeRoute="route('admin.units.store')" :updateRouteBase="route('admin.units.index')">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST">
        
        <x-input 
            name="name"
            label="Unit Name"
            type="text"
            :required="true"
            placeholder="e.g., kg, liter, meter"
            :value="old('name')"
        />

        <x-checkbox
            name="is_active"
            label="Active"
            :checked="old('is_active', true)"
            help-text="Enable this unit to make it available"
        />
    </x-dynamic-modal>

</x-admin-layout>

@push('styles')
@endpush

<script>
let editingUnitId = null;

// Edit function - defined globally and outside ready
window.editUnit = function(unitId) {
    editingUnitId = unitId;
    const modal = $('[data-modal-edit="unit-modal"]');
    const form = modal.find('form');
    const updateRouteBase = modal.data('updateRouteBase');
    
    fetch(updateRouteBase + '/' + unitId + '/edit', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch unit data');
            return response.json();
        })
        .then(data => {
            $('input[name="name"]').val(data.name || '');
            $('input[name="is_active"]').prop('checked', data.is_active ? true : false);

            modal.find('.modal-title').text('Edit Unit');
            modal.find('.submit-btn').text('Update Unit');

            // Update form action and method to update route
            const updateUrl = updateRouteBase + '/' + unitId;
            form.attr('action', updateUrl);
            $('#form-method').val('PUT');

            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'unit-modal' }));
        })
        .catch(error => {
            console.error('Error fetching unit:', error);
            alert('Failed to load unit data');
        });
};

// Delete function - defined globally and outside ready
window.deleteUnit = function(unitId, btn = null) {
    if (!confirm('Are you sure you want to delete this unit? This action cannot be undone.')) {
        return;
    }

    const $deleteBtn = btn ? $(btn) : $();
    $deleteBtn.prop('disabled', true);
    const updateRouteBase = $('[data-modal-edit="unit-modal"]').data('updateRouteBase');
    fetch(updateRouteBase + '/' + unitId, {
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
            // Reload the datatable
            const $table = $('#units_table');
            if ($table.length && $.fn.DataTable.isDataTable($table)) {
                $table.DataTable().ajax.reload();
            }
        } else {
            alert('Error: ' + (data.message || 'Failed to delete'));
            $deleteBtn.prop('disabled', false);
        }
    })
    .catch(error => {
        console.error('Error deleting unit:', error);
        alert('Failed to delete unit');
        $deleteBtn.prop('disabled', false);
    });
};

$(document).ready(function() {
    // Reset form when opening add modal
    $(document).on('click', 'button[type="button"][data-modal-trigger="unit-modal"]', function() {
        editingUnitId = null;
        
        // Reset form fields
        $('input[name="name"]').val('');
        $('input[name="is_active"]').prop('checked', true);

        // Reset modal title and button
        const modal = $('[data-modal-edit="unit-modal"]');
        modal.find('.modal-title').text('Add Unit');
        modal.find('.submit-btn').text('Add Unit');

        // Reset form action and method to store route
        const form = modal.find('form');
        const storeRoute = modal.data('storeRoute');
        form.attr('action', storeRoute);
        $('#form-method').val('POST');
    });

    // Form submission handler - regular form submission
    $(document).on('submit', '[data-modal-edit="unit-modal"] form', function(e) {
        // Allow normal form submission
        editingUnitId = null;

        // Reset modal title and button for next use
        const modal = $('[data-modal-edit="unit-modal"]');
        modal.find('.modal-title').text('Add Unit');
        modal.find('.submit-btn').text('Add Unit');
    });
});
</script>
