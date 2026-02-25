<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Addons & Plugins'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">{{ $page_title ?? $title }}</h1>
        <p class="mt-2 text-gray-600">Upload and manage installed addons.</p>
    </div>

    <form method="POST" action="{{ route('admin.addons.upload') }}" enctype="multipart/form-data" class="mb-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @csrf
        <label for="addon_zip" class="block text-sm font-medium text-gray-700">Upload Addon ZIP</label>
        <div class="mt-2 flex items-center gap-3">
            <input id="addon_zip" type="file" name="addon_zip" accept=".zip" required class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Upload</button>
        </div>
    </form>

    <x-datatable title="Installed Addons" :id="$table_id" data-url="{{ $url }}" :data-columns="json_encode($columns)" data-server-side="true" :data-order="json_encode($order ?? [[0, 'desc']])">
        <thead class="bg-gray-50"><tr>@foreach($columns as $column)<th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">{{ $column['th'] ?? ucfirst($column['data'] ?? '') }}</th>@endforeach</tr></thead>
    </x-datatable>
</x-admin-layout>

