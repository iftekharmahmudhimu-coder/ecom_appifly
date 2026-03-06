<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'VAT & Tax'],
    ]" />

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">VAT & Tax Management</h1>
        </div>
        <button type="button"
                data-modal-trigger="tax-modal"
                @click="$dispatch('open-modal', 'tax-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'tax-modal'}))"
                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
            <i class="fas fa-plus mr-2"></i>Add Tax
        </button>
    </div>

    <x-datatable title="Tax List" id="business-tax-table" data-server-side="false" :data-order="json_encode([[0, 'asc']])">
        <thead class="bg-gray-50">
            <tr>
                <th>SL</th>
                <th>Name</th>
                <th>Percentage</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($taxes as $index => $tax)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $tax['name'] }}</td>
                    <td>{{ (float) $tax['percentage'] }}%</td>
                    <td>
                        <span class="px-2 py-1 text-xs font-bold rounded-full {{ !empty($tax['is_active']) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ !empty($tax['is_active']) ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <button type="button" onclick="editTax({{ (int) $tax['id'] }})" class="px-3 py-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" onclick="deleteTax({{ (int) $tax['id'] }}, this)" class="px-3 py-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-datatable>

    <x-dynamic-modal name="tax-modal" title="Add Tax" :action="route('admin.business_settings.vat_tax.store')" method="POST"
                     submitText="Add Tax" submitColor="purple" :storeRoute="route('admin.business_settings.vat_tax.store')"
                     :updateRouteBase="url('/admin/business-settings/vat-tax')">
        @csrf
        <input type="hidden" name="_method" id="tax-form-method" value="POST">
        <x-input name="name" id="tax_name" label="Tax Name" type="text" :required="true" placeholder="VAT, GST" />
        <x-input name="percentage" id="tax_percentage" label="Tax Percentage" type="number" min="0" step="0.01" :required="true" placeholder="3" />
        <input type="hidden" name="is_active" value="0">
        <x-checkbox name="is_active" id="tax_is_active" label="Active" :checked="true" />
    </x-dynamic-modal>
</x-admin-layout>

<script>
window.editTax = function (taxId) {
    const modal = $('[data-modal-edit="tax-modal"]');
    const form = modal.find('form');
    const updateRouteBase = modal.data('updateRouteBase');

    fetch(updateRouteBase + '/' + taxId + '/edit', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch tax data');
            return response.json();
        })
        .then(data => {
            $('#tax_name').val(data.name || '');
            $('#tax_percentage').val(data.percentage || 0);
            $('#tax_is_active').prop('checked', data.is_active ? true : false);

            modal.find('.modal-title').text('Edit Tax');
            modal.find('.submit-btn').text('Update Tax');

            form.attr('action', updateRouteBase + '/' + taxId);
            $('#tax-form-method').val('PUT');
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'tax-modal' }));
        })
        .catch(error => {
            console.error(error);
            alert('Failed to load tax data.');
        });
};

window.deleteTax = function (taxId, btn = null) {
    if (!confirm('Are you sure you want to delete this tax?')) return;

    const $btn = btn ? $(btn) : $();
    $btn.prop('disabled', true);
    const updateRouteBase = $('[data-modal-edit="tax-modal"]').data('updateRouteBase');

    fetch(updateRouteBase + '/' + taxId, {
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
            alert('Failed to delete tax.');
            $btn.prop('disabled', false);
        });
};

$(document).ready(function () {
    $(document).on('click', 'button[data-modal-trigger="tax-modal"]', function () {
        const modal = $('[data-modal-edit="tax-modal"]');
        const form = modal.find('form');
        $('#tax_name').val('');
        $('#tax_percentage').val('');
        $('#tax_is_active').prop('checked', true);
        modal.find('.modal-title').text('Add Tax');
        modal.find('.submit-btn').text('Add Tax');
        form.attr('action', modal.data('storeRoute'));
        $('#tax-form-method').val('POST');
    });
});
</script>
