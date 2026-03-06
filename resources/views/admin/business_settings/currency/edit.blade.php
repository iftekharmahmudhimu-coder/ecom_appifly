<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Currency', 'url' => route('admin.business_settings.currency.index')],
        ['label' => 'Edit'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Currency</h1>
        <p class="mt-2 text-gray-600">Update currency details and conversion rate.</p>
    </div>

    <form method="POST" action="{{ route('admin.business_settings.currency.update', $currency['id']) }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-6xl">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input label="Currency Name" name="name" :value="old('name', $currency['name'])" required />
                <x-form-input label="Currency Symbol" name="symbol" :value="old('symbol', $currency['symbol'])" required />
                <x-form-input label="Currency Rate (USD=1)" name="rate" type="number" min="0" step="0.0001" :value="old('rate', $currency['rate'])" required />
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Update Currency
                </button>
                <a href="{{ route('admin.business_settings.currency.index') }}" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-900 rounded-lg font-medium hover:bg-gray-300 transition">
                    <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>
