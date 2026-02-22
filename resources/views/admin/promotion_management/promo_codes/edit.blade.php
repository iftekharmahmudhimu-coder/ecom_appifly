<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Promotion Management', 'url' => route('admin.promotion_management.promo_codes.index')],
        ['label' => 'Edit Promo Code'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Promo Code</h1>
        <p class="mt-2 text-gray-600">Update promo code settings and availability.</p>
    </div>

    <form method="POST" action="{{ route('admin.promotion_management.promo_codes.update', $promo_code) }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-6xl">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <x-form-label for="seller_ids">Select shops</x-form-label>
                <select id="seller_ids" name="seller_ids[]" data-placeholder="Select shops" multiple class="js-select2 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                    @php($selectedSellerIds = collect(old('seller_ids', $promo_code->sellers->pluck('id')->all())))
                    @foreach($sellers as $seller)
                        <option value="{{ $seller->id }}" @selected($selectedSellerIds->contains($seller->id))>{{ $seller->shop_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input label="Coupon Code" name="code" type="text" :value="old('code', $promo_code->code)" placeholder="Coupon code" required />
                <x-form-input label="Discount Type" name="discount_type" type="select" required>
                    <option value="amount" @selected(old('discount_type', $promo_code->discount_type) === 'amount')>Amount</option>
                    <option value="percentage" @selected(old('discount_type', $promo_code->discount_type) === 'percentage')>Percentage</option>
                </x-form-input>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input label="Discount" name="discount_value" type="number" min="0.01" step="0.01" :value="old('discount_value', $promo_code->discount_value)" placeholder="Discount" required />
                <x-form-input label="Minimum Order Amount" name="min_order_amount" type="number" min="0" step="0.01" :value="old('min_order_amount', $promo_code->min_order_amount)" placeholder="Minimum Order Amount" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input label="Limit For Single User" name="per_user_limit" type="number" min="1" step="1" :value="old('per_user_limit', $promo_code->per_user_limit)" placeholder="exm: 5" />
                <x-form-input label="Maximum Discount Amount" name="max_discount_amount" type="number" min="0" step="0.01" :value="old('max_discount_amount', $promo_code->max_discount_amount)" placeholder="exm: 300" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input label="Start Date" name="start_date" type="date" :value="old('start_date', optional($promo_code->starts_at)->format('Y-m-d'))" required />
                <x-form-input label="Start Time" name="start_time" type="time" :value="old('start_time', optional($promo_code->starts_at)->format('H:i'))" required />
                <x-form-input label="Expired Date" name="end_date" type="date" :value="old('end_date', optional($promo_code->ends_at)->format('Y-m-d'))" required />
                <x-form-input label="Expired Time" name="end_time" type="time" :value="old('end_time', optional($promo_code->ends_at)->format('H:i'))" required />
            </div>

            <input type="hidden" name="is_active" value="0">
            <x-checkbox name="is_active" label="Active" :checked="old('is_active', $promo_code->is_active)" />

            <div class="flex gap-4 pt-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Update Promo
                </button>
                <a href="{{ route('admin.promotion_management.promo_codes.index') }}" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-900 rounded-lg font-medium hover:bg-gray-300 transition">
                    <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>
