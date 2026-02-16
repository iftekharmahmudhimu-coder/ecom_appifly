<x-admin-layout>
    <x-breadcrumb :items="array_merge(
        [['label' => 'Dashboard', 'url' => route('dashboard')]],
        collect($breadcrumb ?? [])->map(fn($item) => ['label' => $item['title'] ?? $item, 'url' => $item['url'] ?? null])->toArray()
    )" />

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? $title }}</h1>
        </div>
        <div class="flex gap-3">
            <button type="button" 
                    data-modal-trigger="color-modal"
                    @click="$dispatch('open-modal', 'color-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'color-modal'}))"
                    class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Add Color
            </button>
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

    <x-dynamic-modal name="color-modal" title="Add Color" :action="route('admin.colors.store')" method="POST" submitText="Add Color" submitColor="purple"
                      :storeRoute="route('admin.colors.store')" :updateRouteBase="route('admin.colors.index')">
        @csrf
        <input type="hidden" name="_method" id="form-method" value="POST">
        
        <x-input
            name="name"
            id="color_name"
            label="Color Name"
            type="text"
            :required="true"
            placeholder="e.g. Royal Blue"
        />

        <div class="mb-3">
            <x-label name="hex_code" label="Hex Code" :required="true" />
            <div class="flex gap-2">
                <input type="color" class="w-12 h-10 rounded border border-gray-300"
                       id="hex_code" name="hex_code" value="#000000" required>
                <input type="text" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 font-mono"
                       id="hex_code_text" placeholder="#000000" value="#000000" required>
            </div>
        </div>

        <x-checkbox
            name="is_active"
            id="is_active"
            label="Active"
            help-text="Enable this color for product selection"
        />
    </x-dynamic-modal>

</x-admin-layout>

<script>
let editingColorId = null;

// Edit function - defined globally and outside ready
window.editColor = function(colorId) {
    editingColorId = colorId;
    const modal = $('[data-modal-edit="color-modal"]');
    const form = modal.find('form');
    const updateRouteBase = modal.data('updateRouteBase');
    
    fetch(updateRouteBase + '/' + colorId + '/edit', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch color data');
            return response.json();
        })
        .then(data => {
            // Populate form fields
            $('#color_name').val(data.name || '');
            $('#hex_code').val(data.hex_code || '#000000');
            $('#hex_code_text').val(data.hex_code || '#000000');
            $('#is_active').prop('checked', data.is_active ? true : false);

            // Update modal title and button text
            modal.find('.modal-title').text('Edit Color');
            modal.find('.submit-btn').text('Update Color');

            // Update form action and method to update route
            const updateUrl = updateRouteBase + '/' + colorId;
            form.attr('action', updateUrl);
            $('#form-method').val('PUT');

            // Open the modal
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'color-modal' }));
        })
        .catch(error => {
            console.error('Error fetching color:', error);
            alert('Failed to load color data');
        });
};

// Delete function - defined globally and outside ready
window.deleteColor = function(colorId, btn = null) {
    if (!confirm('Are you sure you want to delete this color? This action cannot be undone.')) {
        return;
    }

    const $deleteBtn = btn ? $(btn) : $();
    $deleteBtn.prop('disabled', true);

    const modal = $('[data-modal-edit="color-modal"]');
    const updateRouteBase = modal.data('updateRouteBase');

    fetch(updateRouteBase + '/' + colorId, {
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
            const $table = $('#colors-table');
            if ($table.length && $.fn.DataTable.isDataTable($table)) {
                $table.DataTable().ajax.reload();
            }
        } else {
            alert('Error: ' + (data.message || 'Failed to delete'));
            $deleteBtn.prop('disabled', false);
        }
    })
    .catch(error => {
        console.error('Error deleting color:', error);
        alert('Failed to delete color');
        $deleteBtn.prop('disabled', false);
    });
};

$(document).ready(function() {
    // Reset form when opening add modal
    $(document).on('click', 'button[type="button"][data-modal-trigger="color-modal"]', function() {
        editingColorId = null;
        
        // Reset form fields
        $('#color_name').val('');
        $('#hex_code').val('#000000');
        $('#hex_code_text').val('#000000');
        $('#is_active').prop('checked', true);

        // Reset modal title and button
        const modal = $('[data-modal-edit="color-modal"]');
        modal.find('.modal-title').text('Add Color');
        modal.find('.submit-btn').text('Add Color');

        // Reset form action and method to store route
        const form = modal.find('form');
        const storeRoute = modal.data('storeRoute');
        form.attr('action', storeRoute);
        $('#form-method').val('POST');
    });

    // Form submission handler - regular form submission
    $(document).on('submit', '[data-modal-edit="color-modal"] form', function(e) {
        // Allow normal form submission
        editingColorId = null;

        // Reset modal title and button for next use
        const modal = $('[data-modal-edit="color-modal"]');
        modal.find('.modal-title').text('Add Color');
        modal.find('.submit-btn').text('Add Color');
    });

    // Sync color inputs
    $(document).on('input', '#hex_code', function() {
        $('#hex_code_text').val($(this).val());
    });

    $(document).on('input', '#hex_code_text', function() {
        const val = $(this).val();
        if (/^#[0-9A-F]{6}$/i.test(val)) {
            $('#hex_code').val(val);
        }
    });
});
</script>
