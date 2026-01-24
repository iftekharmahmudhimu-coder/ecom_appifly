<x-admin-layout>
    <x-breadcrumb :items="array_merge(
        [['label' => 'Dashboard', 'url' => route('dashboard')]],
        collect($breadcrumb ?? [])->map(fn($item) => ['label' => $item['title'] ?? $item, 'url' => $item['url'] ?? null])->toArray()
    )" />

    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">{{ $size->name }}</h1>
            <p class="text-sm text-gray-500">Size details and metadata</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.sizes.edit', $size) }}" class="inline-flex items-center px-3 py-2 bg-yellow-500 text-white rounded">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('admin.sizes.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-200 text-gray-800 rounded">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Size Information</h3>
        <table class="w-full text-sm">
            <tr>
                <th class="text-left text-gray-600 w-1/3">Name</th>
                <td>{{ $size->name }}</td>
            </tr>
            <tr>
                <th class="text-left text-gray-600">Slug</th>
                <td>{{ $size->slug }}</td>
            </tr>
            <tr>
                <th class="text-left text-gray-600">Status</th>
                <td>
                    <span class="px-2 py-1 rounded {{ $size->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $size->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
            </tr>
            <tr>
                <th class="text-left text-gray-600">Created</th>
                <td>{{ $size->created_at->format('M d, Y H:i') }}</td>
            </tr>
            <tr>
                <th class="text-left text-gray-600">Updated</th>
                <td>{{ $size->updated_at->format('M d, Y H:i') }}</td>
            </tr>
        </table>
    </div>
</x-admin-layout>
