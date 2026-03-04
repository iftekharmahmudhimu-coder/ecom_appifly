<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'CMS'],
        ['label' => 'Menu', 'url' => route('admin.site_menus.index')],
        ['label' => 'Edit Menu'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Menu Item</h1>
        <p class="mt-2 text-gray-600">Update menu item details and link target.</p>
    </div>

    <form method="POST" action="{{ route('admin.site_menus.update', $menu['id']) }}" class="max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <x-form-input label="Navigation Label" name="label" :value="old('label', $menu['label'] ?? '')" placeholder="Enter Navigation Label" required />

            <x-form-input label="Open Link In" name="target" type="select" required>
                <option value="_self" @selected(old('target', $menu['target'] ?? '_self') === '_self')>Open in the same tab</option>
                <option value="_blank" @selected(old('target', $menu['target'] ?? '_self') === '_blank')>Open in new tab</option>
            </x-form-input>

            <x-form-input label="Select Page" name="page_id" type="select">
                <option value="">Select from pages</option>
                @foreach ($pages as $page)
                    <option value="{{ $page['id'] }}" @selected((int) old('page_id', $menu['page_id'] ?? 0) === (int) $page['id'])>{{ $page['name'] }}</option>
                @endforeach
            </x-form-input>

            <x-form-input label="Custom URL (Optional)" name="custom_url" type="url" :value="old('custom_url', ($menu['link_type'] ?? '') === 'custom' ? ($menu['page'] ?? '') : '')" placeholder="https://example.com" />

            <input type="hidden" name="is_active" value="0">
            <x-checkbox name="is_active" label="Is Active" :checked="(bool) old('is_active', $menu['is_active'] ?? false)" value="1" />

            <div class="flex gap-4 pt-2">
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-2 font-medium text-white hover:bg-indigo-700">
                    <i data-lucide="save" class="mr-2 h-4 w-4"></i>
                    Update
                </button>
                <a href="{{ route('admin.site_menus.index') }}" class="inline-flex items-center rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 hover:bg-gray-300">
                    <i data-lucide="x" class="mr-2 h-4 w-4"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>
