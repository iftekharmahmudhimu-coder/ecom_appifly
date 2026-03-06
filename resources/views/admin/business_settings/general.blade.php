<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'General Settings'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">General Settings</h1>
        <p class="mt-2 text-gray-600">Configure business information, payment methods, shop policy, and withdraw limits.</p>
    </div>

    @php
        $basic = $settings['basic_info'] ?? [];
        $shops = $settings['shops'] ?? [];
        $withdraw = $settings['withdraw'] ?? [];
    @endphp

    <form method="POST" action="{{ route('admin.business_settings.general.update') }}" class="space-y-6 max-w-7xl">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="border-b border-slate-200 px-6 py-4 bg-slate-50">
                <h2 class="text-xl font-semibold text-slate-900">Business Information</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-6">
                <x-form-input label="Company Name" name="company_name" :value="$basic['company_name'] ?? ''" placeholder="Enter Company Name / Business Name" />
                <x-form-input label="Company Email" name="company_email" type="email" :value="$basic['company_email'] ?? ''" />
                <x-form-input label="Company Phone" name="company_phone" :value="$basic['company_phone'] ?? ''" />

                <x-form-input label="Business Model" name="business_model" type="select" required>
                    <option value="single_shop" @selected(($basic['business_model'] ?? 'multi_shop') === 'single_shop')>Single Shop</option>
                    <option value="multi_shop" @selected(($basic['business_model'] ?? 'multi_shop') === 'multi_shop')>Multi Shop</option>
                </x-form-input>
                <x-form-input label="Currency Position" name="currency_position" type="select" required>
                    <option value="left" @selected(($basic['currency_position'] ?? 'left') === 'left')>($) Left</option>
                    <option value="right" @selected(($basic['currency_position'] ?? 'left') === 'right')>Right ($)</option>
                </x-form-input>
                <x-form-input label="Time Zone" name="time_zone" :value="$basic['time_zone'] ?? ''" required />
                <x-form-input label="Return Order Within Days" name="return_order_days" type="number" min="0" step="1" :value="$basic['return_order_days'] ?? 0" required />
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="border-b border-slate-200 px-6 py-4 bg-slate-50">
                <h2 class="text-xl font-semibold text-slate-900">Payment Method Setup</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-6">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-base font-semibold text-slate-900">Cash on Delivery</h3>
                        <input type="hidden" name="cash_on_delivery" value="0">
                        <x-checkbox name="cash_on_delivery" label="Enable" :checked="(bool) ($basic['cash_on_delivery'] ?? true)" value="1" />
                    </div>
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-base font-semibold text-slate-900">Online Payment</h3>
                        <input type="hidden" name="online_payment" value="0">
                        <x-checkbox name="online_payment" label="Enable" :checked="(bool) ($basic['online_payment'] ?? true)" value="1" />
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="border-b border-slate-200 px-6 py-4 bg-slate-50">
                <h2 class="text-xl font-semibold text-slate-900">Shop Setup</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-6">
                <x-form-input label="Commission Value" name="commission_value" type="number" min="0" step="0.01" :value="$shops['commission_value'] ?? 0" />
                <x-form-input label="Commission Type" name="commission_type" type="select" required>
                    <option value="fixed" @selected(($shops['commission_type'] ?? 'fixed') === 'fixed')>Fixed Amount</option>
                    <option value="percent" @selected(($shops['commission_type'] ?? 'fixed') === 'percent')>Percentage</option>
                </x-form-input>
                <x-form-input label="Commission Charge" name="commission_charge" type="select" required>
                    <option value="per_order" @selected(($shops['commission_charge'] ?? 'per_order') === 'per_order')>Per Order</option>
                    <option value="per_product" @selected(($shops['commission_charge'] ?? 'per_order') === 'per_product')>Per Product</option>
                </x-form-input>
            </div>
            <div class="grid gap-3 px-6 pb-6 md:grid-cols-2">
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                    <input type="hidden" name="commission_enabled" value="0">
                    <x-checkbox name="commission_enabled" label="Commission Enable" :checked="(bool) ($shops['commission_enabled'] ?? true)" value="1" />
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                    <input type="hidden" name="subscription_enabled" value="0">
                    <x-checkbox name="subscription_enabled" label="Subscription Enable" :checked="(bool) ($shops['subscription_enabled'] ?? false)" value="1" />
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                    <input type="hidden" name="pos_enabled" value="0">
                    <x-checkbox name="pos_enabled" label="Enable POS in Shop Panel" :checked="(bool) ($shops['pos_enabled'] ?? true)" value="1" />
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                    <input type="hidden" name="shop_registration" value="0">
                    <x-checkbox name="shop_registration" label="Shop Registration" :checked="(bool) ($shops['shop_registration'] ?? true)" value="1" />
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                    <input type="hidden" name="need_product_approval" value="0">
                    <x-checkbox name="need_product_approval" label="Need Product Approval" :checked="(bool) ($shops['need_product_approval'] ?? true)" value="1" />
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                    <input type="hidden" name="update_product_approval" value="0">
                    <x-checkbox name="update_product_approval" label="Update Product Approval" :checked="(bool) ($shops['update_product_approval'] ?? true)" value="1" />
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="border-b border-slate-200 px-6 py-4 bg-slate-50">
                <h2 class="text-xl font-semibold text-slate-900">Withdraw Setup</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-6">
                <x-form-input label="Min Withdraw Amount" name="min_withdraw_amount" type="number" min="0" step="0.01" :value="$withdraw['min_withdraw_amount'] ?? 0" />
                <x-form-input label="Max Withdraw Amount" name="max_withdraw_amount" type="number" min="0" step="0.01" :value="$withdraw['max_withdraw_amount'] ?? 0" />
                <x-form-input label="Min Day Withdraw Request" name="min_withdraw_days" type="number" min="0" step="1" :value="$withdraw['min_withdraw_days'] ?? 0" />
            </div>
        </div>

        <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                Save and Update
            </button>
            <a href="{{ route('admin.business_settings.general') }}" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-900 rounded-lg font-medium hover:bg-gray-300 transition">
                <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                Cancel
            </a>
        </div>
    </form>
</x-admin-layout>
