<x-admin-layout>
    <x-breadcrumb :items="array_merge(
        [['label' => 'Dashboard', 'url' => route('dashboard')]],
        collect($breadcrumb ?? [])->map(fn($item) => ['label' => $item['title'] ?? $item, 'url' => $item['url'] ?? null])->toArray()
    )" />

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? $title }}</h1>
        </div>
        <div class="flex gap-3">
            <button type="button"
                    id="addCountryBtn"
                    data-modal-trigger="country-modal"
                    @click="$dispatch('open-modal', 'country-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'country-modal'}))"
                    class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Add Country
            </button>
        </div>
    </div>

    <x-admin-datatable title="{{ $title ?? 'List' }}" :id="$table_id"
        data-url="{{ $url }}"
        data-columns="{{ json_encode($columns) }}"
        data-server-side="true"
        data-order="{{ json_encode($order ?? [[1, 'asc']]) }}"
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

    <x-modal name="country-modal" focusable data-modal-edit="country-modal" data-store-route="{{ route('admin.countries.store') }}" data-update-route-base="{{ url('/admin/countries') }}">
        <form method="POST" action="{{ route('admin.countries.store') }}" class="p-6">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <h2 class="text-lg font-medium text-gray-900 modal-title">
                Add Country
            </h2>

            <div class="mt-6">
                <x-input-label for="country_name" value="Country Name" />
                <x-text-input id="country_name" name="name" type="text" class="mt-1 block w-full" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="country_phone_code" value="Phone Code" />
                <x-text-input id="country_phone_code" name="phone_code" type="text" class="mt-1 block w-full" placeholder="Ex: 93" />
                <x-input-error :messages="$errors->get('phone_code')" class="mt-2" />
            </div>

            <div class="mt-4">
                <label class="inline-flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <x-checkbox id="country_is_active" name="is_active" value="1" checked />
                    <span class="ms-2 text-sm text-gray-600">Active</span>
                </label>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Cancel
                </x-secondary-button>
                <x-primary-button class="ms-3 submit-btn">
                    Add Country
                </x-primary-button>
            </div>
        </form>
    </x-modal>
</x-admin-layout>

@push('scripts')
<script>
let editingCountryId = null;

window.editCountry = function(countryId) {
    editingCountryId = countryId;
    const modal = $('[data-modal-edit="country-modal"]');
    const form = modal.find('form');
    const updateRouteBase = modal.data('updateRouteBase');

    fetch(updateRouteBase + '/' + countryId + '/edit', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('Failed to fetch country data');
        return response.json();
    })
    .then(data => {
        $('#country_name').val(data.name || '');
        $('#country_phone_code').val(data.phone_code || '');
        $('#country_is_active').prop('checked', data.is_active ? true : false);

        modal.find('.modal-title').text('Edit Country');
        modal.find('.submit-btn').text('Update Country');

        form.attr('action', updateRouteBase + '/' + countryId);
        $('#form-method').val('PUT');

        window.dispatchEvent(new CustomEvent('open-modal', { detail: 'country-modal' }));
    })
    .catch(error => {
        console.error('Error fetching country:', error);
        alert('Failed to load country data');
    });
};

window.deleteCountry = function(countryId, btn = null) {
    if (!confirm('Are you sure you want to delete this country? This action cannot be undone.')) {
        return;
    }

    const $deleteBtn = btn ? $(btn) : $();
    $deleteBtn.prop('disabled', true);

    const modal = $('[data-modal-edit="country-modal"]');
    const updateRouteBase = modal.data('updateRouteBase');

    fetch(updateRouteBase + '/' + countryId, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest',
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
            const $table = $('#countries_table');
            if ($table.length && $.fn.DataTable.isDataTable($table)) {
                $table.DataTable().ajax.reload();
            }
        } else {
            alert('Error: ' + (data.message || 'Failed to delete'));
            $deleteBtn.prop('disabled', false);
        }
    })
    .catch(error => {
        console.error('Error deleting country:', error);
        alert('Failed to delete country');
        $deleteBtn.prop('disabled', false);
    });
};

$(document).ready(function() {
    $(document).on('click', '#addCountryBtn', function() {
        editingCountryId = null;
        $('#country_name').val('');
        $('#country_phone_code').val('');
        $('#country_is_active').prop('checked', true);

        const modal = $('[data-modal-edit="country-modal"]');
        modal.find('.modal-title').text('Add Country');
        modal.find('.submit-btn').text('Add Country');

        const form = modal.find('form');
        const storeRoute = modal.data('storeRoute');
        form.attr('action', storeRoute);
        $('#form-method').val('POST');

        window.dispatchEvent(new CustomEvent('open-modal', { detail: 'country-modal' }));
    });

    $(document).on('submit', '[data-modal-edit="country-modal"] form', function() {
        editingCountryId = null;

        const modal = $('[data-modal-edit="country-modal"]');
        modal.find('.modal-title').text('Add Country');
        modal.find('.submit-btn').text('Add Country');
    });
});
</script>
@endpush

