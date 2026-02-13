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
                    @click="$dispatch('open-modal', 'brand-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'brand-modal'}))"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Add Brand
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
    <x-dynamic-modal name="brand-modal" title="Add Brand" :action="route('admin.brands.store')" method="POST" submitText="Add Brand" submitColor="indigo">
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
    </x-dynamic-modal>

</x-admin-layout>

@push('styles')
@endpush

<script>
$(document).ready(function() {
    let editingBrandId = null;

    // Edit function
    window.editBrand = function(brandId) {
        editingBrandId = brandId;
        fetch(`{{ route('admin.brands.index') }}/${brandId}/edit`)
            .then(response => {
                if (!response.ok) throw new Error('Failed to fetch brand data');
                return response.json();
            })
            .then(data => {
                $('input[name="name"]').val(data.name || '');
                $('textarea[name="description"]').val(data.description || '');
                $('input[name="is_active"]').prop('checked', data.is_active ? true : false);

                const modal = $('[data-modal-edit="brand-modal"]');
                if (modal.length) {
                    modal.find('.modal-title').text('Edit Brand');
                    modal.find('.submit-btn').text('Update Brand');
                }

                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'brand-modal' }));
            })
            .catch(error => {
                console.error('Error fetching brand:', error);
                alert('Failed to load brand data');
            });
    };

    // Delete function
    window.deleteBrand = function(brandId) {
        if (!confirm('Are you sure you want to delete this brand? This action cannot be undone.')) {
            return;
        }

        const $deleteBtn = $(event.target).closest('button');
        $deleteBtn.prop('disabled', true);

        fetch(`{{ route('admin.brands.index') }}/${brandId}`, {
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
                const $table = $('#brands_table');
                if ($table.length && $.fn.DataTable.isDataTable($table)) {
                    $table.DataTable().ajax.reload();
                }
            } else {
                alert('Error: ' + (data.message || 'Failed to delete'));
                $deleteBtn.prop('disabled', false);
            }
        })
        .catch(error => {
            console.error('Error deleting brand:', error);
            alert('Failed to delete brand');
            $deleteBtn.prop('disabled', false);
        });
    };
});
</script>

