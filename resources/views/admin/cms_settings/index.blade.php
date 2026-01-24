<x-admin-layout>
    <x-breadcrumb :items="array_merge(
        [['label' => 'Dashboard', 'url' => route('dashboard')]],
        collect($breadcrumb ?? [])->map(fn($item) => ['label' => $item['title'] ?? $item, 'url' => $item['url'] ?? null])->toArray()
    )" />

    <div class="mb-6">
        <h1 class="text-2xl font-semibold">CMS Settings</h1>
        <p class="text-sm text-gray-500">Manage grouped CMS settings</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach($settings as $group => $group_settings)
            <div class="bg-white rounded-lg shadow p-4">
                <h5 class="font-medium">{{ ucfirst($group) }}</h5>
                <p class="text-xs text-gray-500 mb-3">{{ count($group_settings) }} settings</p>
                <a href="{{ route('admin.cms_settings.edit', $group) }}" class="inline-block w-full text-center px-3 py-2 bg-indigo-600 text-white rounded">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
            </div>
        @endforeach
    </div>
</x-admin-layout>

