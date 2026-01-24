<x-admin-layout>
    <x-breadcrumb :items="array_merge(
        [['label' => 'Dashboard', 'url' => route('dashboard')]],
        collect($breadcrumb ?? [])->map(fn($item) => ['label' => $item['title'] ?? $item, 'url' => $item['url'] ?? null])->toArray()
    )" />

    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">{{ $color->name }}</h1>
            <p class="text-sm text-gray-500">Color details and metadata</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.colors.edit', $color) }}" class="inline-flex items-center px-3 py-2 bg-yellow-500 text-white rounded">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('admin.colors.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-200 text-gray-800 rounded">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Color Information</h3>
            <table class="w-full text-sm">
                <tr>
                    <th class="text-left text-gray-600 w-1/3">Name</th>
                    <td>{{ $color->name }}</td>
                </tr>
                <tr>
                    <th class="text-left text-gray-600">Color</th>
                    <td>
                        <div style="width: 60px; height: 60px; background-color: {{ $color->hex_code }}; border: 1px solid #ddd; border-radius: 4px;"></div>
                    </td>
                </tr>
                <tr>
                    <th class="text-left text-gray-600">Hex Code</th>
                    <td><code class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $color->hex_code }}</code></td>
                </tr>
                <tr>
                    <th class="text-left text-gray-600">Status</th>
                    <td>
                        <span class="px-2 py-1 rounded {{ $color->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $color->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Meta Information</h3>
            <table class="w-full text-sm">
                <tr>
                    <th class="text-left text-gray-600 w-1/3">Created</th>
                    <td>{{ $color->created_at->format('M d, Y H:i') }}</td>
                </tr>
                <tr>
                    <th class="text-left text-gray-600">Updated</th>
                    <td>{{ $color->updated_at->format('M d, Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</x-admin-layout>
