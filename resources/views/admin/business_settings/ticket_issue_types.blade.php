<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Ticket Issue Types'],
    ]" />

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Ticket Issue Type Management</h1>
        </div>
        <button type="button"
                data-modal-trigger="issue-type-modal"
                @click="$dispatch('open-modal', 'issue-type-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'issue-type-modal'}))"
                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
            <i class="fas fa-plus mr-2"></i>Add Issue Type
        </button>
    </div>

    <x-datatable title="Ticket Issue Type List" id="business-issue-type-table" data-server-side="false" :data-order="json_encode([[0, 'asc']])">
        <thead class="bg-gray-50">
            <tr>
                <th>SL</th>
                <th>Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($types as $index => $type)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $type['name'] }}</td>
                    <td>
                        <span class="px-2 py-1 text-xs font-bold rounded-full {{ !empty($type['is_active']) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ !empty($type['is_active']) ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <button type="button" onclick="editIssueType({{ (int) $type['id'] }})" class="px-3 py-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" onclick="deleteIssueType({{ (int) $type['id'] }}, this)" class="px-3 py-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-datatable>

    <x-dynamic-modal name="issue-type-modal" title="Add Issue Type" :action="route('admin.business_settings.ticket_issue_types.store')" method="POST"
                     submitText="Add Issue Type" submitColor="purple" :storeRoute="route('admin.business_settings.ticket_issue_types.store')"
                     :updateRouteBase="url('/admin/business-settings/ticket-issue-types')">
        @csrf
        <input type="hidden" name="_method" id="issue-type-form-method" value="POST">
        <x-input name="name" id="issue_type_name" label="Issue Type Name" type="text" :required="true" placeholder="Order Issue" />
        <input type="hidden" name="is_active" value="0">
        <x-checkbox name="is_active" id="issue_type_is_active" label="Active" :checked="true" />
    </x-dynamic-modal>
</x-admin-layout>

<script>
window.editIssueType = function (issueTypeId) {
    const modal = $('[data-modal-edit="issue-type-modal"]');
    const form = modal.find('form');
    const updateRouteBase = modal.data('updateRouteBase');

    fetch(updateRouteBase + '/' + issueTypeId + '/edit', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch issue type data');
            return response.json();
        })
        .then(data => {
            $('#issue_type_name').val(data.name || '');
            $('#issue_type_is_active').prop('checked', data.is_active ? true : false);

            modal.find('.modal-title').text('Edit Issue Type');
            modal.find('.submit-btn').text('Update Issue Type');

            form.attr('action', updateRouteBase + '/' + issueTypeId);
            $('#issue-type-form-method').val('PUT');
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'issue-type-modal' }));
        })
        .catch(error => {
            console.error(error);
            alert('Failed to load issue type data.');
        });
};

window.deleteIssueType = function (issueTypeId, btn = null) {
    if (!confirm('Are you sure you want to delete this issue type?')) return;

    const $btn = btn ? $(btn) : $();
    $btn.prop('disabled', true);
    const updateRouteBase = $('[data-modal-edit="issue-type-modal"]').data('updateRouteBase');

    fetch(updateRouteBase + '/' + issueTypeId, {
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
            alert('Failed to delete issue type.');
            $btn.prop('disabled', false);
        });
};

$(document).ready(function () {
    $(document).on('click', 'button[data-modal-trigger="issue-type-modal"]', function () {
        const modal = $('[data-modal-edit="issue-type-modal"]');
        const form = modal.find('form');

        $('#issue_type_name').val('');
        $('#issue_type_is_active').prop('checked', true);

        modal.find('.modal-title').text('Add Issue Type');
        modal.find('.submit-btn').text('Add Issue Type');
        form.attr('action', modal.data('storeRoute'));
        $('#issue-type-form-method').val('POST');
    });
});
</script>
