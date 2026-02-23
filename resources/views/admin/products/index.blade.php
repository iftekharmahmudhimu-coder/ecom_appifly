<x-admin-layout>
    <x-breadcrumb :items="array_merge(
        [['label' => 'Dashboard', 'url' => route('dashboard')]],
        collect($breadcrumb ?? [])->map(fn($item) => ['label' => $item['title'] ?? $item, 'url' => $item['url'] ?? null])->toArray()
    )" />

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? $title }}</h1>
        </div>
        <div>{!! $action_button ?? '' !!}</div>
    </div>

    <x-datatable title="{{ $title ?? 'List' }}" :id="$table_id"
        data-url="{{ $url }}"
        data-columns="{{ json_encode($columns) }}"
        data-server-side="true"
        data-order="{{ json_encode($order ?? [[10, 'desc']]) }}"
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
</x-admin-layout>

<script>
window.deleteProduct = function(id) {
    const tableId = @json('#' . ($table_id ?? 'products_table'));
    if (!confirm('Are you sure you want to delete this product?')) {
        return;
    }

    const deleteUrlTemplate = @json(route('admin.products.destroy', ['product' => '__ID__']));
    const deleteUrl = deleteUrlTemplate.replace('__ID__', String(id));
    fetch(deleteUrl, {
        method: 'DELETE',
        credentials: 'same-origin',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    }).then(async (response) => {
        const contentType = response.headers.get('content-type') || '';
        const data = contentType.includes('application/json') ? await response.json() : null;

        if (!response.ok || (data && data.success === false)) {
            throw new Error((data && data.message) ? data.message : 'Failed to delete product');
        }

        if (window.jQuery && window.jQuery.fn.DataTable.isDataTable(tableId)) {
            window.jQuery(tableId).DataTable().ajax.reload(null, false);
        } else {
            window.location.reload();
        }
    }).catch((error) => {
        const fallbackForm = document.createElement('form');
        fallbackForm.method = 'POST';
        fallbackForm.action = deleteUrl;
        fallbackForm.innerHTML = `
            <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(fallbackForm);
        fallbackForm.submit();
    });
};
</script>
