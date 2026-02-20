<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Promotion Management', 'url' => route('admin.promotion_management.promo_codes.index')],
        ['label' => 'Edit Promo Code'],
    ]" />

    <div class="max-w-6xl">
        <h1 class="text-3xl font-bold text-slate-900">Edit Promo Code</h1>

        <form action="{{ route('admin.promotion_management.promo_codes.update', $promo_code) }}" method="POST" class="mt-6 space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="seller_ids" class="mb-1 block text-sm font-semibold text-slate-700">Select shops</label>
                    <select id="seller_ids" name="seller_ids[]" data-placeholder="Select shops" multiple class="js-select2 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                        @php($selectedSellerIds = collect(old('seller_ids', $promo_code->sellers->pluck('id')->all())))
                        @foreach($sellers as $seller)
                            <option value="{{ $seller->id }}" @selected($selectedSellerIds->contains($seller->id))>{{ $seller->shop_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="code" class="mb-1 block text-sm font-semibold text-slate-700">Coupon Code <span class="text-red-600">*</span></label>
                    <input id="code" name="code" type="text" required value="{{ old('code', $promo_code->code) }}" placeholder="Coupon code" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                </div>
                <div>
                    <label for="discount_type" class="mb-1 block text-sm font-semibold text-slate-700">Discount Type <span class="text-red-600">*</span></label>
                    <select id="discount_type" name="discount_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                        <option value="amount" @selected(old('discount_type', $promo_code->discount_type) === 'amount')>Amount</option>
                        <option value="percentage" @selected(old('discount_type', $promo_code->discount_type) === 'percentage')>Percentage</option>
                    </select>
                </div>

                <div>
                    <label for="discount_value" class="mb-1 block text-sm font-semibold text-slate-700">Discount <span class="text-red-600">*</span></label>
                    <input id="discount_value" name="discount_value" type="number" min="0.01" step="0.01" required value="{{ old('discount_value', $promo_code->discount_value) }}" placeholder="Discount" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                </div>
                <div>
                    <label for="min_order_amount" class="mb-1 block text-sm font-semibold text-slate-700">Minimum Order Amount <span class="text-red-600">*</span></label>
                    <input id="min_order_amount" name="min_order_amount" type="number" min="0" step="0.01" required value="{{ old('min_order_amount', $promo_code->min_order_amount) }}" placeholder="Minimum Order Amount" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                </div>

                <div>
                    <label for="per_user_limit" class="mb-1 block text-sm font-semibold text-slate-700">Limit For Single User</label>
                    <input id="per_user_limit" name="per_user_limit" type="number" min="1" step="1" value="{{ old('per_user_limit', $promo_code->per_user_limit) }}" placeholder="exm: 5" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                </div>
                <div>
                    <label for="max_discount_amount" class="mb-1 block text-sm font-semibold text-slate-700">Maximum Discount Amount</label>
                    <input id="max_discount_amount" name="max_discount_amount" type="number" min="0" step="0.01" value="{{ old('max_discount_amount', $promo_code->max_discount_amount) }}" placeholder="exm: 300" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                </div>

                <div>
                    <label for="start_date" class="mb-1 block text-sm font-semibold text-slate-700">Start Date <span class="text-red-600">*</span></label>
                    <input id="start_date" name="start_date" type="date" required value="{{ old('start_date', optional($promo_code->starts_at)->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                </div>
                <div>
                    <label for="start_time" class="mb-1 block text-sm font-semibold text-slate-700">Start Time <span class="text-red-600">*</span></label>
                    <input id="start_time" name="start_time" type="time" required value="{{ old('start_time', optional($promo_code->starts_at)->format('H:i')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                </div>

                <div>
                    <label for="end_date" class="mb-1 block text-sm font-semibold text-slate-700">Expired Date <span class="text-red-600">*</span></label>
                    <input id="end_date" name="end_date" type="date" required value="{{ old('end_date', optional($promo_code->ends_at)->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                </div>
                <div>
                    <label for="end_time" class="mb-1 block text-sm font-semibold text-slate-700">Expired Time <span class="text-red-600">*</span></label>
                    <input id="end_time" name="end_time" type="time" required value="{{ old('end_time', optional($promo_code->ends_at)->format('H:i')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-pink-500 focus:outline-none focus:ring-2 focus:ring-pink-100">
                </div>

                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promo_code->is_active)) class="h-4 w-4 rounded border-slate-300 text-pink-600 focus:ring-pink-500">
                        Active
                    </label>
                </div>
            </div>

            <div class="flex justify-between border-t border-slate-200 pt-4">
                <a href="{{ route('admin.promotion_management.promo_codes.index') }}" class="rounded-lg bg-slate-200 px-6 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-300">Cancel</a>
                <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Update Promo</button>
            </div>
        </form>
    </div>
</x-admin-layout>
