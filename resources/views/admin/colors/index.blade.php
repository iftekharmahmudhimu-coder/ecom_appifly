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
    <x-dynamic-modal name="color-modal" title="Add Color" :action="route('admin.colors.store')" method="POST" submitText="Add Color" submitColor="purple">
        <x-input 
            name="name"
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
            label="Active"
            :checked="old('is_active', true)"
            help-text="Enable this color to make it available"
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
<script>
document.addEventListener('DOMContentLoaded', function () {
    const hex = document.getElementById('hex_code');
    const hexText = document.getElementById('hex_code_text');
    if (hex && hexText) {
        hex.addEventListener('change', function() { hexText.value = this.value; });
        hexText.addEventListener('change', function() { hex.value = this.value; });
    }
});
</script>
@endpush

