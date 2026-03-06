<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => '3rd Party Config'],['label' => 'Payment Gateways']]" />
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Payment Gateways</h1>
        <p class="mt-2 text-gray-600">Configure Stripe and PayPal credentials for checkout.</p>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <form method="POST" action="{{ route('admin.payment_gateways.update', 'stripe') }}" enctype="multipart/form-data" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            @csrf
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-2xl font-semibold text-gray-900">Stripe</h2>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" {{ !empty($stripe['active']) ? 'checked' : '' }}>
                    Active
                </label>
            </div>
            <x-form-input label="Mode" name="mode" type="select" required>
                <option value="test" @selected(($stripe['mode'] ?? 'test') === 'test')>Test</option>
                <option value="live" @selected(($stripe['mode'] ?? 'test') === 'live')>Live</option>
            </x-form-input>
            <x-form-input label="Secret Key" name="secret_key" :value="$stripe['secret_key']" required />
            <x-form-input label="Published Key" name="publishable_key" :value="$stripe['publishable_key']" required />
            <x-form-input label="Payment Gateway Title" name="title" :value="$stripe['title']" required />
            <x-form-input label="Choose Logo" name="logo" type="file" />
            @if(!empty($stripe['logo_path']))
                <p class="mt-2 text-sm text-slate-600">Current logo: {{ $stripe['logo_path'] }}</p>
            @endif
            <div class="mt-5 text-right">
                <button class="rounded-lg bg-indigo-600 px-5 py-2 font-medium text-white hover:bg-indigo-700">Save And Update</button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.payment_gateways.update', 'paypal') }}" enctype="multipart/form-data" class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            @csrf
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-2xl font-semibold text-gray-900">PayPal</h2>
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" {{ !empty($paypal['active']) ? 'checked' : '' }}>
                    Active
                </label>
            </div>
            <x-form-input label="Mode" name="mode" type="select" required>
                <option value="test" @selected(($paypal['mode'] ?? 'test') === 'test')>Test</option>
                <option value="live" @selected(($paypal['mode'] ?? 'test') === 'live')>Live</option>
            </x-form-input>
            <x-form-input label="Client Id" name="client_id" :value="$paypal['client_id']" required />
            <x-form-input label="Client Secret" name="client_secret" :value="$paypal['client_secret']" required />
            <x-form-input label="Payment Gateway Title" name="title" :value="$paypal['title']" required />
            <x-form-input label="Choose Logo" name="logo" type="file" />
            @if(!empty($paypal['logo_path']))
                <p class="mt-2 text-sm text-slate-600">Current logo: {{ $paypal['logo_path'] }}</p>
            @endif
            <div class="mt-5 text-right">
                <button class="rounded-lg bg-indigo-600 px-5 py-2 font-medium text-white hover:bg-indigo-700">Save And Update</button>
            </div>
        </form>
    </div>
</x-admin-layout>


