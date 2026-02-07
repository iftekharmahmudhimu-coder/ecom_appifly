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
        data-columns="{{ htmlspecialchars(json_encode($columns), ENT_QUOTES, 'UTF-8') }}"
        data-order="{{ htmlspecialchars(json_encode($order ?? [[0, 'desc']]), ENT_QUOTES, 'UTF-8') }}"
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
<link href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css" rel="stylesheet">
@endpush

