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

