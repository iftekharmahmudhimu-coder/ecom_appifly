<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Currency'],
    ]" />

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Currency Management</h1>
        </div>
        <button type="button"
                data-modal-trigger="currency-modal"
                @click="$dispatch('open-modal', 'currency-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'currency-modal'}))"
                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
            <i class="fas fa-plus mr-2"></i>Add Currency
        </button>
    </div>

    <x-datatable title="Currency List" id="business-currency-table" data-server-side="false" :data-order="json_encode([[0, 'asc']])">
        <thead class="bg-gray-50">
            <tr>
                <th>Name</th>
                <th>Symbol</th>
                <th>Rate</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($currencies as $currency)
                <tr>
                    <td>{{ $currency['name'] }}</td>
                    <td>{{ $currency['symbol'] }}</td>
                    <td>{{ number_format((float) ($currency['rate'] ?? 0), 4) }}</td>
                    <td>
                        <span class="px-2 py-1 text-xs font-bold rounded-full {{ !empty($currency['is_active']) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ !empty($currency['is_active']) ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <button type="button" onclick="editCurrency({{ (int) $currency['id'] }})" class="px-3 py-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" onclick="deleteCurrency({{ (int) $currency['id'] }}, this)" class="px-3 py-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-datatable>

    <x-dynamic-modal name="currency-modal" title="Add Currency" :action="route('admin.business_settings.currency.store')" method="POST"
                     submitText="Add Currency" submitColor="purple" :storeRoute="route('admin.business_settings.currency.store')"
                     :updateRouteBase="url('/admin/business-settings/currency')">
        @csrf
        <input type="hidden" name="_method" id="currency-form-method" value="POST">
        <x-input name="name" id="currency_name" label="Currency Name" type="text" :required="true" placeholder="USD, EUR, INR" />
        <x-input name="symbol" id="currency_symbol" label="Currency Symbol" type="text" :required="true" placeholder="$, EUR, INR" />
        <x-input name="rate" id="currency_rate" label="Currency Rate (USD=1)" type="number" min="0" step="0.0001" :required="true" placeholder="1" />
        <input type="hidden" name="is_active" value="0">
        <x-checkbox name="is_active" id="currency_is_active" label="Active" :checked="true" />
    </x-dynamic-modal>
</x-admin-layout>

<script>
window.editCurrency = function (currencyId) {
    const modal = $('[data-modal-edit="currency-modal"]');
    const form = modal.find('form');
    const updateRouteBase = modal.data('updateRouteBase');

    fetch(updateRouteBase + '/' + currencyId + '/edit', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch currency data');
            return response.json();
        })
        .then(data => {
            $('#currency_name').val(data.name || '');
            $('#currency_symbol').val(data.symbol || '');
            $('#currency_rate').val(data.rate || 0);
            $('#currency_is_active').prop('checked', data.is_active ? true : false);

            modal.find('.modal-title').text('Edit Currency');
            modal.find('.submit-btn').text('Update Currency');

            form.attr('action', updateRouteBase + '/' + currencyId);
            $('#currency-form-method').val('PUT');

            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'currency-modal' }));
        })
        .catch(error => {
            console.error(error);
            alert('Failed to load currency data.');
        });
};

window.deleteCurrency = function (currencyId, btn = null) {
    if (!confirm('Are you sure you want to delete this currency?')) return;

    const $btn = btn ? $(btn) : $();
    $btn.prop('disabled', true);

    const updateRouteBase = $('[data-modal-edit="currency-modal"]').data('updateRouteBase');
    fetch(updateRouteBase + '/' + currencyId, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
                return;
            }
            throw new Error(data.message || 'Delete failed');
        })
        .catch(error => {
            console.error(error);
            alert('Failed to delete currency.');
            $btn.prop('disabled', false);
        });
};

$(document).ready(function () {
    $(document).on('click', 'button[data-modal-trigger="currency-modal"]', function () {
        const modal = $('[data-modal-edit="currency-modal"]');
        const form = modal.find('form');

        $('#currency_name').val('');
        $('#currency_symbol').val('');
        $('#currency_rate').val('');
        $('#currency_is_active').prop('checked', true);

        modal.find('.modal-title').text('Add Currency');
        modal.find('.submit-btn').text('Add Currency');
        form.attr('action', modal.data('storeRoute'));
        $('#currency-form-method').val('POST');
    });
});
</script>
