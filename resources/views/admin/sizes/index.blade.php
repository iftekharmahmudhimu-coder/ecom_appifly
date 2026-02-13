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
                    @click="$dispatch('open-modal', 'size-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'size-modal'}))"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Add Size
            </button>
            <!-- Regular Create Button -->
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
    <x-dynamic-modal name="size-modal" title="Add Size" :action="route('admin.sizes.store')" method="POST" submitText="Add Size" submitColor="green">
        <x-input 
            name="name"
            label="Size Name"
            type="text"
            :required="true"
            placeholder="e.g., Small, Medium, Large"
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
$(document).ready(function() {
    let editingSizeId = null;

    // Edit function
    window.editSize = function(sizeId) {
        editingSizeId = sizeId;
        fetch(`{{ route('admin.sizes.index') }}/${sizeId}/edit`)
            .then(response => {
                if (!response.ok) throw new Error('Failed to fetch size data');
                return response.json();
            })
            .then(data => {
                $('input[name="name"]').val(data.name || '');
                $('input[name="is_active"]').prop('checked', data.is_active ? true : false);

                const modal = $('[data-modal-edit="size-modal"]');
                if (modal.length) {
                    modal.find('.modal-title').text('Edit Size');
                    modal.find('.submit-btn').text('Update Size');
                }

                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'size-modal' }));
            })
            .catch(error => {
                console.error('Error fetching size:', error);
                alert('Failed to load size data');
            });
    };

    // Delete function
    window.deleteSize = function(sizeId) {
        if (!confirm('Are you sure you want to delete this size? This action cannot be undone.')) {
            return;
        }

        const $deleteBtn = $(event.target).closest('button');
        $deleteBtn.prop('disabled', true);

        fetch(`{{ route('admin.sizes.index') }}/${sizeId}`, {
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
});
</script>

