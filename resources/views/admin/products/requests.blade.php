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

    <div class="mb-4 rounded-lg border border-slate-200 bg-white p-4">
        <div class="grid grid-cols-1 gap-3 md:max-w-xs">
            <label for="requestStatusFilter" class="text-sm font-semibold text-slate-700">Filter Status</label>
            <select id="requestStatusFilter" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="all">All</option>
                <option value="pending">Pending</option>
                <option value="rejected">Rejected</option>
                <option value="approved">Approved</option>
            </select>
        </div>
    </div>

    <x-datatable title="{{ $title ?? 'List' }}" :id="$table_id"
        data-url="{{ $url }}"
        data-columns="{{ json_encode($columns) }}"
        data-server-side="true"
        data-order="{{ json_encode($order ?? [[6, 'desc']]) }}"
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
const requestsBaseUrl = @json(route('admin.products.requests_data'));

function getRequestsStatusFilter() {
    const el = document.getElementById('requestStatusFilter');
    return (el && el.value) ? el.value : 'all';
}

function getRequestsDataUrl() {
    const status = encodeURIComponent(getRequestsStatusFilter());
    return `${requestsBaseUrl}?status=${status}`;
}

function reloadRequestsTable() {
    if (window.jQuery && window.jQuery.fn.DataTable.isDataTable('#product_requests_table')) {
        const dt = window.jQuery('#product_requests_table').DataTable();
        dt.ajax.url(getRequestsDataUrl()).load(null, false);
    } else {
        window.location.reload();
    }
}

window.approveProductRequest = function(productId) {
    if (!confirm('Approve this product request?')) {
        return;
    }

    const urlTemplate = @json(route('admin.products.requests.approve', ['product' => '__ID__']));
    const url = urlTemplate.replace('__ID__', String(productId));

    fetch(url, {
        method: 'PATCH',
        credentials: 'same-origin',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    }).then(() => reloadRequestsTable())
    .catch(() => window.location.reload());
};

window.rejectProductRequest = function(productId) {
    const reviewNote = prompt('Optional reject note (why rejected):') || '';
    if (!confirm('Reject this product request?')) {
        return;
    }

    const urlTemplate = @json(route('admin.products.requests.reject', ['product' => '__ID__']));
    const url = urlTemplate.replace('__ID__', String(productId));

    fetch(url, {
        method: 'PATCH',
        credentials: 'same-origin',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ review_note: reviewNote })
    }).then(() => reloadRequestsTable())
    .catch(() => window.location.reload());
};

document.addEventListener('DOMContentLoaded', function () {
    const filter = document.getElementById('requestStatusFilter');
    if (!filter) return;
    filter.addEventListener('change', function () {
        reloadRequestsTable();
    });
});
</script>
