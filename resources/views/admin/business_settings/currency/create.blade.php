<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Currency', 'url' => route('admin.business_settings.currency.index')],
        ['label' => 'Add'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Add New Currency</h1>
        <p class="mt-2 text-gray-600">Create a new currency for storefront pricing and conversion.</p>
    </div>

    <form method="POST" action="{{ route('admin.business_settings.currency.store') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-6xl">
        @csrf
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input label="Currency Name" name="name" :value="old('name')" placeholder="USD, BDT, INR" required />
                <x-form-input label="Currency Symbol" name="symbol" :value="old('symbol')" placeholder="$, EUR, INR" required />
                <x-form-input label="Currency Rate (USD=1)" name="rate" type="number" min="0" step="0.0001" :value="old('rate')" placeholder="Currency Rate" required />
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Save Currency
                </button>
                <a href="{{ route('admin.business_settings.currency.index') }}" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-900 rounded-lg font-medium hover:bg-gray-300 transition">
                    <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>
