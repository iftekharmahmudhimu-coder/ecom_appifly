<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Social Links'],
    ]" />

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Social Links Management</h1>
        </div>
        <button type="button"
                data-modal-trigger="social-link-modal"
                @click="$dispatch('open-modal', 'social-link-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'social-link-modal'}))"
                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
            <i class="fas fa-plus mr-2"></i>Add Social Link
        </button>
    </div>

    <x-datatable title="Social Link List" id="business-social-link-table" data-server-side="false" :data-order="json_encode([[0, 'asc']])">
        <thead class="bg-gray-50">
            <tr>
                <th>SL</th>
                <th>Name</th>
                <th>Link</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($links as $index => $link)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><i class="{{ $link['icon'] ?? 'fas fa-link' }} mr-2"></i>{{ $link['name'] }}</td>
                    <td>{{ $link['link'] ?: '--' }}</td>
                    <td>
                        <span class="px-2 py-1 text-xs font-bold rounded-full {{ !empty($link['is_active']) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ !empty($link['is_active']) ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <button type="button" onclick="editSocialLink({{ (int) $link['id'] }})" class="px-3 py-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" onclick="deleteSocialLink({{ (int) $link['id'] }}, this)" class="px-3 py-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-datatable>

    <x-dynamic-modal name="social-link-modal" title="Add Social Link" :action="route('admin.business_settings.social_links.store')" method="POST"
                     submitText="Add Social Link" submitColor="purple" :storeRoute="route('admin.business_settings.social_links.store')"
                     :updateRouteBase="url('/admin/business-settings/social-links')">
        @csrf
        <input type="hidden" name="_method" id="social-link-form-method" value="POST">
        <x-input name="name" id="social_link_name" label="Name" type="text" :required="true" placeholder="Facebook" />
        <x-input name="link" id="social_link_url" label="URL" type="url" placeholder="https://facebook.com/..." />
        <x-input name="icon" id="social_link_icon" label="Icon Class" type="text" placeholder="fab fa-facebook" />
        <input type="hidden" name="is_active" value="0">
        <x-checkbox name="is_active" id="social_link_is_active" label="Active" :checked="true" />
    </x-dynamic-modal>
</x-admin-layout>

<script>
window.editSocialLink = function (linkId) {
    const modal = $('[data-modal-edit="social-link-modal"]');
    const form = modal.find('form');
    const updateRouteBase = modal.data('updateRouteBase');

    fetch(updateRouteBase + '/' + linkId + '/edit', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch social link data');
            return response.json();
        })
        .then(data => {
            $('#social_link_name').val(data.name || '');
            $('#social_link_url').val(data.link || '');
            $('#social_link_icon').val(data.icon || '');
            $('#social_link_is_active').prop('checked', data.is_active ? true : false);

            modal.find('.modal-title').text('Edit Social Link');
            modal.find('.submit-btn').text('Update Social Link');

            form.attr('action', updateRouteBase + '/' + linkId);
            $('#social-link-form-method').val('PUT');
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'social-link-modal' }));
        })
        .catch(error => {
            console.error(error);
            alert('Failed to load social link data.');
        });
};

window.deleteSocialLink = function (linkId, btn = null) {
    if (!confirm('Are you sure you want to delete this social link?')) return;

    const $btn = btn ? $(btn) : $();
    $btn.prop('disabled', true);
    const updateRouteBase = $('[data-modal-edit="social-link-modal"]').data('updateRouteBase');

    fetch(updateRouteBase + '/' + linkId, {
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
            alert('Failed to delete social link.');
            $btn.prop('disabled', false);
        });
};

$(document).ready(function () {
    $(document).on('click', 'button[data-modal-trigger="social-link-modal"]', function () {
        const modal = $('[data-modal-edit="social-link-modal"]');
        const form = modal.find('form');

        $('#social_link_name').val('');
        $('#social_link_url').val('');
        $('#social_link_icon').val('');
        $('#social_link_is_active').prop('checked', true);

        modal.find('.modal-title').text('Add Social Link');
        modal.find('.submit-btn').text('Add Social Link');
        form.attr('action', modal.data('storeRoute'));
        $('#social-link-form-method').val('POST');
    });
});
</script>
