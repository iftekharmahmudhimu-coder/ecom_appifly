<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Subscription Plans', 'url' => route('admin.subscription_plans.index')],
        ['label' => 'Create Plan'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Create New Plan</h1>
        <p class="mt-2 text-gray-600">Add a new subscription plan.</p>
    </div>

    <form method="POST" action="{{ route('admin.subscription_plans.store') }}" class="max-w-6xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        @csrf
        <div class="space-y-6">
            <x-form-input label="Name" name="name" placeholder="Enter Name" required />
            <x-form-input label="Short Description" name="short_description" type="textarea" rows="2" placeholder="Enter short description" />
            <x-form-input label="Description" name="description" type="textarea" rows="5" placeholder="Description" />
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-form-input label="Price" name="price" type="number" step="0.01" placeholder="Price" required />
                <x-form-input label="Duration (days)" name="duration" type="number" min="1" placeholder="Duration" />
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-form-input label="Sell Limit" name="sell_limit" type="number" min="0" placeholder="Sell Limit" />
                <div class="pt-7">
                    <input type="hidden" name="is_popular" value="0">
                    <x-checkbox name="is_popular" label="Is Popular" :checked="false" value="1" />
                </div>
            </div>
            <div class="flex gap-4 pt-4">
                <button type="submit" class="inline-flex items-center rounded-lg bg-indigo-600 px-6 py-2 font-medium text-white hover:bg-indigo-700">
                    <i data-lucide="save" class="mr-2 h-4 w-4"></i>
                    Submit
                </button>
                <a href="{{ route('admin.subscription_plans.index') }}" class="inline-flex items-center rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 hover:bg-gray-300">
                    <i data-lucide="x" class="mr-2 h-4 w-4"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>


