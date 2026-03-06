<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => '3rd Party Config'],['label' => 'SMS Gateway']]" />
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">SMS Configuration</h1>
        <p class="mt-2 text-gray-600">Configure provider credentials. Only one provider can stay active at a time.</p>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <form method="POST" action="{{ route('admin.sms_config.update', 'twilio') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            @csrf
            <h2 class="mb-5 text-2xl font-semibold text-gray-900">Twilio</h2>
            <x-form-input label="Status" name="status" type="select"><option value="active" @selected(($twilio['status'] ?? '') === 'active')>Active</option><option value="inactive" @selected(($twilio['status'] ?? '') === 'inactive')>Inactive</option></x-form-input>
            <x-form-input label="Twilio SID" name="sid" :value="$twilio['sid'] ?? ''" />
            <x-form-input label="Twilio Token" name="token" :value="$twilio['token'] ?? ''" />
            <x-form-input label="Twilio From" name="from" :value="$twilio['from'] ?? ''" />
            <button class="mt-5 rounded-lg bg-indigo-600 px-5 py-2 font-medium text-white hover:bg-indigo-700">Update</button>
        </form>

        <form method="POST" action="{{ route('admin.sms_config.update', 'telesign') }}" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            @csrf
            <h2 class="mb-5 text-2xl font-semibold text-gray-900">Telesign</h2>
            <x-form-input label="Status" name="status" type="select"><option value="active" @selected(($telesign['status'] ?? '') === 'active')>Active</option><option value="inactive" @selected(($telesign['status'] ?? '') === 'inactive')>Inactive</option></x-form-input>
            <x-form-input label="Customer ID" name="customer_id" :value="$telesign['customer_id'] ?? ''" />
            <x-form-input label="API KEY" name="api_key" :value="$telesign['api_key'] ?? ''" />
            <button class="mt-5 rounded-lg bg-indigo-600 px-5 py-2 font-medium text-white hover:bg-indigo-700">Update</button>
        </form>
    </div>
</x-admin-layout>


