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

    <x-admin-datatable title="{{ $title ?? 'List' }}">
        <table id="{{ $table_id }}" class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    @foreach($columns as $column)
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            {{ $column['th'] ?? ucfirst($column['data'] ?? '') }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200"></tbody>
        </table>
    </x-admin-datatable>

</x-admin-layout>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#{{ $table_id }}').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: '{{ $url }}',
            columns: @json($columns),
            order: [[0, 'desc']]
        });
    });
</script>
@endpush
<x-datatable 
    :title="$title ?? 'Units'" 
    :columns="$columns"
    :url="$url"
    table-id="{{ $table_id }}"
    header-title="{{ $page_title }}"
    :action-button="$action_button ?? null"
/>

