<x-admin-layout>
    <x-breadcrumb :items="array_merge(
        [['label' => 'Dashboard', 'url' => route('dashboard')]],
        collect($breadcrumb ?? [])->map(fn($item) => ['label' => $item['title'] ?? $item, 'url' => $item['url'] ?? null])->toArray()
    )" />

    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? $title }}</h1>
        </div>
        <div>{!! $action_button ?? '' !!}</div>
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

</x-admin-layout>

@push('styles')
@endpush

<script>
$(document).ready(function() {
    let editingCategoryId = null;

    // Edit function
    window.editCategory = function(categoryId) {
        editingCategoryId = categoryId;
        fetch(`{{ route('admin.categories.index') }}/${categoryId}/edit`)
            .then(response => {
                if (!response.ok) throw new Error('Failed to fetch category data');
                return response.json();
            })
            .then(data => {
                $('input[name="name"]').val(data.name || '');
                $('textarea[name="description"]').val(data.description || '');
                $('input[name="is_active"]').prop('checked', data.is_active ? true : false);

                const modal = $('[data-modal-edit="category-modal"]');
                if (modal.length) {
                    modal.find('.modal-title').text('Edit Category');
                    modal.find('.submit-btn').text('Update Category');
                }

                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'category-modal' }));
            })
            .catch(error => {
                console.error('Error fetching category:', error);
                alert('Failed to load category data');
            });
    };

    // Delete function
    window.deleteCategory = function(categoryId) {
        if (!confirm('Are you sure you want to delete this category? This action cannot be undone.')) {
            return;
        }

        const $deleteBtn = $(event.target).closest('button');
        $deleteBtn.prop('disabled', true);

        fetch(`{{ route('admin.categories.index') }}/${categoryId}`, {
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
});
</script>

