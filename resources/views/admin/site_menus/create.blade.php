<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'CMS'],
        ['label' => 'Menu', 'url' => route('admin.site_menus.index')],
        ['label' => 'Add Menu'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Add Menu Item</h1>
        <p class="mt-2 text-gray-600">Create a menu item and link it to a page or custom URL.</p>
    </div>

    <form method="POST" action="{{ route('admin.site_menus.store') }}" class="max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @csrf
        <div class="space-y-6">
            <x-form-input label="Navigation Label" name="label" placeholder="Enter Navigation Label" required />

            <x-form-input label="Open Link In" name="target" type="select" required>
                <option value="_self" @selected(old('target', '_self') === '_self')>Open in the same tab</option>
                <option value="_blank" @selected(old('target') === '_blank')>Open in new tab</option>
            </x-form-input>

            <x-form-input label="Select Page" name="page_id" type="select">
                <option value="">Select from pages</option>
                @foreach ($pages as $page)
                    <option value="{{ $page['id'] }}" @selected(old('page_id') == $page['id'])>{{ $page['name'] }}</option>
                @endforeach
            </x-form-input>

            <x-form-input label="Custom URL (Optional)" name="custom_url" type="url" :value="old('custom_url')" placeholder="https://example.com" />

            <input type="hidden" name="is_active" value="0">
            <x-checkbox name="is_active" label="Is Active" :checked="(bool) old('is_active', true)" value="1" />

            <div class="flex gap-4 pt-2">
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-2 font-medium text-white hover:bg-indigo-700">
                    <i data-lucide="save" class="mr-2 h-4 w-4"></i>
                    Submit
                </button>
                <a href="{{ route('admin.site_menus.index') }}" class="inline-flex items-center rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 hover:bg-gray-300">
                    <i data-lucide="x" class="mr-2 h-4 w-4"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>
