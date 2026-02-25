<x-admin-layout>
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => route('dashboard')],['label' => '3rd Party Config'],['label' => 'Payment Gateways']]" />
    <h1 class="text-4xl font-semibold">Payment Gateways</h1>

    <div class="grid gap-4 xl:grid-cols-2">
        <form method="POST" action="{{ route('admin.payment_gateways.update', 'stripe') }}" class="rounded-xl border border-slate-200 bg-white p-5">
            @csrf
            <div class="mb-4 flex items-center justify-between"><h2 class="text-4xl font-bold">STRIPE</h2><label class="flex items-center gap-2 text-rose-600 font-semibold">On <input type="checkbox" name="active" value="1" {{ !empty($stripe['active']) ? 'checked' : '' }}></label></div>
            <x-form-input label="Mode" name="mode" :value="$stripe['mode']" required />
            <x-form-input label="Secret Key" name="secret_key" :value="$stripe['secret_key']" required />
            <x-form-input label="Published Key" name="publishable_key" :value="$stripe['publishable_key']" required />
            <x-form-input label="Payment Gateway Title" name="title" :value="$stripe['title']" required />
            <x-form-input label="Choose Logo" name="logo" type="file" />
            <div class="mt-4 text-right"><button class="rounded bg-rose-600 px-5 py-2 text-white">Save And Update</button></div>
        </form>

        <form method="POST" action="{{ route('admin.payment_gateways.update', 'paypal') }}" class="rounded-xl border border-slate-200 bg-white p-5">
            @csrf
            <div class="mb-4 flex items-center justify-between"><h2 class="text-4xl font-bold">PAYPAL</h2><label class="flex items-center gap-2 text-rose-600 font-semibold">On <input type="checkbox" name="active" value="1" {{ !empty($paypal['active']) ? 'checked' : '' }}></label></div>
            <x-form-input label="Mode" name="mode" :value="$paypal['mode']" required />
            <x-form-input label="Client Id" name="client_id" :value="$paypal['client_id']" required />
            <x-form-input label="Client Secret" name="client_secret" :value="$paypal['client_secret']" required />
            <x-form-input label="Payment Gateway Title" name="title" :value="$paypal['title']" required />
            <x-form-input label="Choose Logo" name="logo" type="file" />
            <div class="mt-4 text-right"><button class="rounded bg-rose-600 px-5 py-2 text-white">Save And Update</button></div>
        </form>
    </div>
</x-admin-layout>


