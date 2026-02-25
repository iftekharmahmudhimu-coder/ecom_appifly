<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'CMS'],
        ['label' => 'Menu'],
    ]" />

    <div class="mb-8 flex items-center justify-between">
        <div><h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? $title }}</h1></div>
        <div>{!! $action_button ?? '' !!}</div>
    </div>

    <x-datatable title="{{ $title ?? 'List' }}" :id="$table_id" data-url="{{ $url }}" :data-columns="json_encode($columns)" data-server-side="true" :data-order="json_encode($order ?? [[0, 'desc']])">
        <thead class="bg-gray-50"><tr>@foreach($columns as $column)<th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">{{ $column['th'] ?? ucfirst($column['data'] ?? '') }}</th>@endforeach</tr></thead>
    </x-datatable>

    <x-dynamic-modal name="menu-create-modal" title="Add New Menu" :action="route('admin.site_menus.store')" method="POST" submitText="Submit" submitColor="indigo" :storeRoute="route('admin.site_menus.store')" :updateRouteBase="route('admin.site_menus.index')" maxWidth="2xl">
        @csrf
        <x-form-input label="Navigation Label" name="label" placeholder="Enter Navigation Label" required />
        <x-form-input label="Open Link In" name="target" type="select" required>
            <option value="_self">Open in the same tab</option>
            <option value="_blank">Open in new tab</option>
        </x-form-input>
        <x-form-input label="Select Page" name="page" placeholder="Select Page" />
        <x-form-input label="Custom URL" name="custom_url" type="url" placeholder="https://example.com" />
        <input type="hidden" name="is_active" value="0">
        <x-checkbox name="is_active" label="Is Active" :checked="false" value="1" />
    </x-dynamic-modal>
</x-admin-layout>

