<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => '3rd Party Config'],['label' => 'SMS Gateway']]" />
    <h1 class="text-4xl font-semibold">SMS Configuration</h1>
    <span class="inline-block rounded bg-indigo-700 px-2 py-1 text-xs font-semibold text-white">You can active only one provider at a time</span>

    <div class="grid gap-4 xl:grid-cols-2">
        <form method="POST" action="{{ route('admin.sms_config.update', 'twilio') }}" class="rounded-xl border border-slate-200 bg-white p-5">
            @csrf
            <h2 class="mb-4 text-3xl font-bold text-rose-600">twilio</h2>
            <x-form-input label="Status" name="status" type="select"><option value="active" @selected(($twilio['status'] ?? '') === 'active')>Active</option><option value="inactive" @selected(($twilio['status'] ?? '') === 'inactive')>Inactive</option></x-form-input>
            <x-form-input label="Twilio SID" name="sid" :value="$twilio['sid'] ?? ''" />
            <x-form-input label="Twilio Token" name="token" :value="$twilio['token'] ?? ''" />
            <x-form-input label="Twilio From" name="from" :value="$twilio['from'] ?? ''" />
            <button class="mt-4 rounded bg-rose-600 px-5 py-2 text-white">Update</button>
        </form>

        <form method="POST" action="{{ route('admin.sms_config.update', 'telesign') }}" class="rounded-xl border border-slate-200 bg-white p-5">
            @csrf
            <h2 class="mb-4 text-3xl font-bold text-blue-700">telesign</h2>
            <x-form-input label="Status" name="status" type="select"><option value="active" @selected(($telesign['status'] ?? '') === 'active')>Active</option><option value="inactive" @selected(($telesign['status'] ?? '') === 'inactive')>Inactive</option></x-form-input>
            <x-form-input label="Customer ID" name="customer_id" :value="$telesign['customer_id'] ?? ''" />
            <x-form-input label="API KEY" name="api_key" :value="$telesign['api_key'] ?? ''" />
            <button class="mt-4 rounded bg-rose-600 px-5 py-2 text-white">Update</button>
        </form>
    </div>
</x-admin-layout>


