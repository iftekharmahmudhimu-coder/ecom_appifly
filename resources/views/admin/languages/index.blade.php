<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Languages'],
    ]" />

    <div class="mb-8 flex items-center justify-between">
        <div><h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? $title }}</h1></div>
        <div>{!! $action_button ?? '' !!}</div>
    </div>

    <x-datatable title="{{ $title ?? 'List' }}" :id="$table_id" data-url="{{ $url }}" :data-columns="json_encode($columns)" data-server-side="true" :data-order="json_encode($order ?? [[0, 'desc']])">
        <thead class="bg-gray-50"><tr>@foreach($columns as $column)<th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">{{ $column['th'] ?? ucfirst($column['data'] ?? '') }}</th>@endforeach</tr></thead>
    </x-datatable>

    <x-dynamic-modal name="language-create-modal" title="Add Language" :action="route('admin.languages.store')" method="POST" submitText="Submit" submitColor="indigo" :storeRoute="route('admin.languages.store')" :updateRouteBase="route('admin.languages.index')" maxWidth="lg">
        @csrf
        <x-form-input label="Title" name="title" placeholder="Bangla" required />
        <x-form-input label="Code" name="name" placeholder="bn" required />
    </x-dynamic-modal>
</x-admin-layout>

