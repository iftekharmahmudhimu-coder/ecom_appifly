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
        data-order="{{ json_encode($order ?? [[5, 'desc']]) }}"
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
window.deleteUser = function(id) {
    if (!confirm('Are you sure you want to delete this user?')) {
        return;
    }

    const deleteUrl = @json(route('admin.users.destroy', ['user' => '__ID__'])).replace('__ID__', id);
    fetch(deleteUrl, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    }).then(async (response) => {
        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Failed to delete user');
        }

        if (window.jQuery && window.jQuery.fn.DataTable.isDataTable('#users_table')) {
            window.jQuery('#users_table').DataTable().ajax.reload(null, false);
        }
    }).catch((error) => {
        alert(error.message);
    });
};
</script>

