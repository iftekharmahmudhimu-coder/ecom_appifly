<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Sellers', 'url' => route('admin.sellers.index')],
        ['label' => 'Edit'],
    ]" />

    <div class="max-w-5xl">
        <h1 class="text-3xl font-bold text-gray-900">Edit Seller</h1>
        <p class="mt-1 text-sm text-gray-600">Update seller profile and status.</p>

        <form action="{{ route('admin.sellers.update', $seller) }}" method="POST" class="mt-6 space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="shop_name" class="mb-1 block text-sm font-semibold text-slate-700">Shop Name <span class="text-red-600">*</span></label>
                    <input id="shop_name" name="shop_name" type="text" required value="{{ old('shop_name', $seller->shop_name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <div>
                    <label for="commission_rate" class="mb-1 block text-sm font-semibold text-slate-700">Commission Rate (%)</label>
                    <input id="commission_rate" name="commission_rate" type="number" step="0.01" min="0" max="100" value="{{ old('commission_rate', $seller->commission_rate) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <div class="md:col-span-2">
                    <label for="shop_description" class="mb-1 block text-sm font-semibold text-slate-700">Shop Description</label>
                    <textarea id="shop_description" name="shop_description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">{{ old('shop_description', $seller->shop_description) }}</textarea>
                </div>

                <div>
                    <label for="contact_person" class="mb-1 block text-sm font-semibold text-slate-700">Contact Person</label>
                    <input id="contact_person" name="contact_person" type="text" value="{{ old('contact_person', $seller->contact_person) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="phone" class="mb-1 block text-sm font-semibold text-slate-700">Phone</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $seller->phone) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $seller->email) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="address" class="mb-1 block text-sm font-semibold text-slate-700">Address</label>
                    <input id="address" name="address" type="text" value="{{ old('address', $seller->address) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="city" class="mb-1 block text-sm font-semibold text-slate-700">City</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $seller->city) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="state" class="mb-1 block text-sm font-semibold text-slate-700">State</label>
                    <input id="state" name="state" type="text" value="{{ old('state', $seller->state) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="postal_code" class="mb-1 block text-sm font-semibold text-slate-700">Postal Code</label>
                    <input id="postal_code" name="postal_code" type="text" value="{{ old('postal_code', $seller->postal_code) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="country" class="mb-1 block text-sm font-semibold text-slate-700">Country</label>
                    <input id="country" name="country" type="text" value="{{ old('country', $seller->country) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="bank_account_name" class="mb-1 block text-sm font-semibold text-slate-700">Bank Account Name</label>
                    <input id="bank_account_name" name="bank_account_name" type="text" value="{{ old('bank_account_name', $seller->bank_account_name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="bank_name" class="mb-1 block text-sm font-semibold text-slate-700">Bank Name</label>
                    <input id="bank_name" name="bank_name" type="text" value="{{ old('bank_name', $seller->bank_name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="bank_account_number" class="mb-1 block text-sm font-semibold text-slate-700">Bank Account Number</label>
                    <input id="bank_account_number" name="bank_account_number" type="text" value="{{ old('bank_account_number', $seller->bank_account_number) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-6">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="hidden" name="is_verified" value="0">
                    <input type="checkbox" name="is_verified" value="1" @checked(old('is_verified', $seller->is_verified)) class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    Verified
                </label>

                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $seller->is_active)) class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    Active
                </label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Update Seller</button>
                <a href="{{ route('admin.sellers.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>
