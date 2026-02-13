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
                    @click="$dispatch('open-modal', 'color-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'color-modal'}))"
                    class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Add Color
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
    <x-dynamic-modal name="color-modal" title="Add Color" :action="route('admin.colors.store')" method="POST" submitText="Add Color" submitColor="purple">
        <x-input
            name="name"
            id="color_name"
            label="Color Name"
            type="text"
            :required="true"
            placeholder="Enter color name"
        />

        <div class="mb-3">
            <x-label name="hex_code" label="Hex Code" :required="true" />
            <div class="flex gap-2">
                <input type="color" class="w-12 h-10 rounded border border-gray-300 @error('hex_code') border-red-500 @enderror"
                       id="hex_code" name="hex_code" value="{{ old('hex_code', '#000000') }}" required>
                <input type="text" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 @error('hex_code') border-red-500 @enderror"
                       id="hex_code_text" placeholder="#000000"
                       value="{{ old('hex_code', '#000000') }}" required>
            </div>
            @error('hex_code')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <x-checkbox
            name="is_active"
            id="is_active"
            label="Active"
            :checked="old('is_active', true)"
            help-text="Enable this color to make it available"
        />
    </x-dynamic-modal>

</x-admin-layout>

@push('styles')
@endpush

<script>
$(document).ready(function() {
    let editingColorId = null;

    // Edit function
    window.editColor = function(colorId) {
        editingColorId = colorId;
        fetch(`{{ route('admin.colors.index') }}/${colorId}/edit`)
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
                const modal = $('[data-modal-edit="color-modal"]');
                if (modal.length) {
                    modal.find('.modal-title').text('Edit Color');
                    modal.find('.submit-btn').text('Update Color');
                }

                // Open the modal
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'color-modal' }));
            })
            .catch(error => {
                console.error('Error fetching color:', error);
                alert('Failed to load color data');
            });
    };

    // Delete function
    window.deleteColor = function(colorId) {
        if (!confirm('Are you sure you want to delete this color? This action cannot be undone.')) {
            return;
        }

        const $deleteBtn = $(event.target).closest('button');
        $deleteBtn.prop('disabled', true);

        fetch(`{{ route('admin.colors.index') }}/${colorId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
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

    // Form submission handler
    $('form[action="{{ route('admin.colors.store') }}"]').on('submit', function(e) {
        e.preventDefault();

        const $form = $(this);
        const $submitBtn = $form.find('button[type="submit"]');
        $submitBtn.prop('disabled', true);

        const formData = new FormData($form[0]);
        const method = editingColorId ? 'PUT' : 'POST';
        const url = editingColorId
            ? `{{ route('admin.colors.index') }}/${editingColorId}`
            : $form.attr('action');

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('Request failed');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert(data.message);
                editingColorId = null;

                // Reset form
                $form[0].reset();
                $('#color_name').val('');
                $('#hex_code').val('#000000');
                $('#hex_code_text').val('#000000');
                $('#is_active').prop('checked', true);

                // Reset modal title and button
                const modal = $('[data-modal-edit="color-modal"]');
                if (modal.length) {
                    modal.find('.modal-title').text('Add Color');
                    modal.find('.submit-btn').text('Add Color');
                }

                // Close modal and reload table
                window.dispatchEvent(new CustomEvent('close-modal'));
                const $table = $('#colors-table');
                if ($table.length && $.fn.DataTable.isDataTable($table)) {
                    $table.DataTable().ajax.reload();
                }
            } else {
                alert('Error: ' + (data.message || 'Failed to save'));
                $submitBtn.prop('disabled', false);
            }
        })
        .catch(error => {
            console.error('Error saving color:', error);
            alert('Failed to save color');
            $submitBtn.prop('disabled', false);
        });
    });

    // Sync color inputs
    $('#hex_code').on('input', function() {
        $('#hex_code_text').val($(this).val());
    });

    $('#hex_code_text').on('input', function() {
        const val = $(this).val();
        if (/^#[0-9A-F]{6}$/i.test(val)) {
            $('#hex_code').val(val);
        }
    });
});
</script>

