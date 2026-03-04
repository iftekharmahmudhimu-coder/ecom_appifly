<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Theme Colors'],
    ]" />

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Theme Color Management</h1>
        </div>
        <div class="flex gap-2">
            <button type="button"
                    data-modal-trigger="theme-current-modal"
                    @click="$dispatch('open-modal', 'theme-current-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'theme-current-modal'}))"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                <i class="fas fa-palette mr-2"></i>Edit Current Colors
            </button>
            <button type="button"
                    data-modal-trigger="theme-palette-modal"
                    @click="$dispatch('open-modal', 'theme-palette-modal'); window.dispatchEvent(new CustomEvent('open-modal', {detail: 'theme-palette-modal'}))"
                    class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
                <i class="fas fa-plus mr-2"></i>Add Palette Color
            </button>
        </div>
    </div>

    <x-datatable title="Current Colors" id="business-theme-current-table" data-server-side="false" :data-order="json_encode([[0, 'asc']])">
        <thead class="bg-gray-50">
            <tr>
                <th>Type</th>
                <th>Hex</th>
                <th>Preview</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Primary</td>
                <td>{{ strtoupper((string) ($settings['primary'] ?? '#EB2E61')) }}</td>
                <td><span class="inline-block w-16 h-6 rounded border border-gray-200" style="background: {{ $settings['primary'] ?? '#EB2E61' }}"></span></td>
            </tr>
            <tr>
                <td>Secondary</td>
                <td>{{ strtoupper((string) ($settings['secondary'] ?? '#FBD5DF')) }}</td>
                <td><span class="inline-block w-16 h-6 rounded border border-gray-200" style="background: {{ $settings['secondary'] ?? '#FBD5DF' }}"></span></td>
            </tr>
        </tbody>
    </x-datatable>

    <div class="mt-6">
        <x-datatable title="Palette Colors" id="business-theme-palette-table" data-server-side="false" :data-order="json_encode([[0, 'asc']])">
            <thead class="bg-gray-50">
                <tr>
                    <th>SL</th>
                    <th>Hex</th>
                    <th>Preview</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach(($settings['palette'] ?? []) as $index => $color)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ strtoupper((string) ($color['hex'] ?? '')) }}</td>
                        <td><span class="inline-block w-20 h-6 rounded border border-gray-200" style="background: {{ $color['hex'] ?? '#000000' }}"></span></td>
                        <td>
                            <div class="flex gap-2">
                                <button type="button" onclick="editPaletteColor({{ (int) ($color['id'] ?? 0) }})" class="px-3 py-1 text-xs font-medium rounded bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button type="button" onclick="deletePaletteColor({{ (int) ($color['id'] ?? 0) }}, this)" class="px-3 py-1 text-xs font-medium rounded bg-red-50 text-red-700 hover:bg-red-100 transition">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-datatable>
    </div>

    <x-dynamic-modal name="theme-current-modal" title="Edit Current Colors" :action="route('admin.business_settings.theme_colors.update')" method="POST"
                     submitText="Save Colors" submitColor="blue" :storeRoute="route('admin.business_settings.theme_colors.update')"
                     :updateRouteBase="route('admin.business_settings.theme_colors.update')">
        @csrf
        <x-input name="primary" id="theme_primary" label="Primary Color" type="text" :required="true" :value="strtoupper((string) ($settings['primary'] ?? '#EB2E61'))" placeholder="#EB2E61" />
        <x-input name="secondary" id="theme_secondary" label="Secondary Color" type="text" :required="true" :value="strtoupper((string) ($settings['secondary'] ?? '#FBD5DF'))" placeholder="#FBD5DF" />
    </x-dynamic-modal>

    <x-dynamic-modal name="theme-palette-modal" title="Add Palette Color" :action="route('admin.business_settings.theme_colors.palette.store')" method="POST"
                     submitText="Add Color" submitColor="purple" :storeRoute="route('admin.business_settings.theme_colors.palette.store')"
                     :updateRouteBase="url('/admin/business-settings/theme-colors/palette')">
        @csrf
        <input type="hidden" name="_method" id="theme-palette-form-method" value="POST">
        <x-input name="hex" id="theme_palette_hex" label="Hex Color" type="text" :required="true" placeholder="#AABBCC" />
    </x-dynamic-modal>
</x-admin-layout>

<script>
window.editPaletteColor = function (colorId) {
    const modal = $('[data-modal-edit="theme-palette-modal"]');
    const form = modal.find('form');
    const updateRouteBase = modal.data('updateRouteBase');

    fetch(updateRouteBase + '/' + colorId + '/edit', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch palette color');
            return response.json();
        })
        .then(data => {
            $('#theme_palette_hex').val(data.hex || '#000000');
            modal.find('.modal-title').text('Edit Palette Color');
            modal.find('.submit-btn').text('Update Color');
            form.attr('action', updateRouteBase + '/' + colorId);
            $('#theme-palette-form-method').val('PUT');
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'theme-palette-modal' }));
        })
        .catch(error => {
            console.error(error);
            alert('Failed to load palette color.');
        });
};

window.deletePaletteColor = function (colorId, btn = null) {
    if (!confirm('Are you sure you want to delete this palette color?')) return;

    const $btn = btn ? $(btn) : $();
    $btn.prop('disabled', true);
    const updateRouteBase = $('[data-modal-edit="theme-palette-modal"]').data('updateRouteBase');

    fetch(updateRouteBase + '/' + colorId, {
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
            alert('Failed to delete palette color.');
            $btn.prop('disabled', false);
        });
};

$(document).ready(function () {
    $(document).on('click', 'button[data-modal-trigger="theme-palette-modal"]', function () {
        const modal = $('[data-modal-edit="theme-palette-modal"]');
        const form = modal.find('form');

        $('#theme_palette_hex').val('');
        modal.find('.modal-title').text('Add Palette Color');
        modal.find('.submit-btn').text('Add Color');
        form.attr('action', modal.data('storeRoute'));
        $('#theme-palette-form-method').val('POST');
    });
});
</script>
