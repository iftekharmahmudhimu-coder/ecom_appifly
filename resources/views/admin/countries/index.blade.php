<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')], ['label' => 'Countries']]" />

    <div class="mb-8 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-900">{{ $page_title }}</h1>
        <div>{!! $action_button !!}</div>
    </div>

    <x-datatable :title="$title" :id="$table_id" :data-url="$url" :data-columns="json_encode($columns)" data-server-side="true">
        <thead class="bg-gray-50">
            <tr>
                @foreach($columns as $column)
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">{{ $column['th'] }}</th>
                @endforeach
            </tr>
        </thead>
    </x-datatable>

    <x-modal name="country-modal" focusable>
        <form id="countryForm" method="POST" class="p-6">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <h2 class="text-lg font-medium text-gray-900 modal-title">Add Country</h2>

            <div class="mt-6">
                <x-input-label for="country_name" value="Country Name" />
                <x-text-input id="country_name" name="name" type="text" class="mt-1 block w-full" required />
            </div>

            <div class="mt-4">
                <x-input-label for="country_phone_code" value="Phone Code" />
                <x-text-input id="country_phone_code" name="phone_code" type="text" class="mt-1 block w-full" />
            </div>

            <div class="mt-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" id="country_is_active" name="is_active" value="1" checked class="rounded border-gray-300 text-indigo-600 shadow-sm">
                    <span class="ms-2 text-sm text-gray-600">Active</span>
                </label>
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">Cancel</x-secondary-button>
                <x-primary-button class="ms-3 submit-btn">Save Country</x-primary-button>
            </div>
        </form>
    </x-modal>
</x-admin-layout>

<script>
    (function () {
        const editUrlTemplate = @json(route('admin.countries.edit', ['country' => '__ID__']));
        const updateUrlTemplate = @json(route('admin.countries.update', ['country' => '__ID__']));
        const deleteUrlTemplate = @json(route('admin.countries.destroy', ['country' => '__ID__']));
        const tableId = "#countries_table";

        window.openCountryModal = function () {
            const formEl = document.getElementById('countryForm');
            if (formEl) formEl.reset();
            $('#form-method').val('POST');
            $('#countryForm').attr('action', "{{ route('admin.countries.store') }}");
            $('.modal-title').text('Add Country');
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'country-modal' }));
        };

        window.editCountry = function (id) {
            $.get(editUrlTemplate.replace('__ID__', id), function (data) {
                $('#country_name').val(data.name || '');
                $('#country_phone_code').val(data.phone_code || '');
                $('#country_is_active').prop('checked', Number(data.is_active) === 1 || data.is_active === true);

                $('#form-method').val('PUT');
                $('#countryForm').attr('action', updateUrlTemplate.replace('__ID__', id));
                $('.modal-title').text('Edit Country');
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'country-modal' }));
            }).fail(function () {
                alert('Failed to load country data');
            });
        };

        window.deleteCountry = function (id) {
            if (!confirm('Are you sure?')) return;
            $.ajax({
                url: deleteUrlTemplate.replace('__ID__', id),
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function () {
                    if ($(tableId).length && $.fn.DataTable.isDataTable(tableId)) {
                        $(tableId).DataTable().ajax.reload(null, false);
                    }
                },
                error: function () {
                    alert('Failed to delete country');
                }
            });
        };

        $(function () {
            $('#countryForm').on('submit', function (e) {
                e.preventDefault();
                const form = $(this);
                const isUpdate = String($('#form-method').val() || 'POST').toUpperCase() === 'PUT';
                $.ajax({
                    url: form.attr('action'),
                    method: isUpdate ? 'PUT' : 'POST',
                    data: form.serialize(),
                    success: function () {
                        const formEl = document.getElementById('countryForm');
                        if (formEl) formEl.reset();
                        $('#form-method').val('POST');
                        $('#countryForm').attr('action', "{{ route('admin.countries.store') }}");
                        $('.modal-title').text('Add Country');
                        window.dispatchEvent(new CustomEvent('close-modal', { detail: 'country-modal' }));
                        if ($(tableId).length && $.fn.DataTable.isDataTable(tableId)) {
                            $(tableId).DataTable().ajax.reload(null, false);
                        }
                    },
                    error: function (err) {
                        const message = err?.responseJSON?.message || 'Validation Error';
                        const errors = err?.responseJSON?.errors || {};
                        const firstField = Object.keys(errors)[0];
                        const firstError = firstField ? (errors[firstField]?.[0] || '') : '';
                        alert(firstError ? `${message}\n${firstError}` : message);
                    }
                });
            });
        });
    })();
</script>
