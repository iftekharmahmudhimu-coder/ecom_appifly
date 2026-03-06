<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'CMS'],
        ['label' => 'Pages', 'url' => route('admin.custom_pages.index')],
        ['label' => 'Add New Page'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Add New Page</h1>
        <p class="mt-2 text-gray-600">Create a new custom page.</p>
    </div>

    <form method="POST" action="{{ route('admin.custom_pages.store') }}" class="max-w-6xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @csrf
        <div class="space-y-6">
            <x-form-input label="Page Name" name="name" placeholder="Page Name" required />
            <x-form-input label="Content" name="content" type="textarea" rows="10" placeholder="Page content" />
            <div class="flex gap-4 pt-4">
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-2 font-medium text-white hover:bg-indigo-700">
                    <i data-lucide="save" class="mr-2 h-4 w-4"></i>
                    Submit
                </button>
                <a href="{{ route('admin.custom_pages.index') }}" class="inline-flex items-center rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 hover:bg-gray-300">
                    <i data-lucide="x" class="mr-2 h-4 w-4"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>


