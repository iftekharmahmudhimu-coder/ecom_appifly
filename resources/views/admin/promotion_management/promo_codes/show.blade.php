<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Promotion Management', 'url' => route('admin.promotion_management.promo_codes.index')],
        ['label' => $promo_code->code],
    ]" />

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $promo_code->code }}</h1>
            <p class="mt-1 text-sm text-gray-600">Promo code details and validity.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.promotion_management.promo_codes.edit', $promo_code) }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Edit</a>
            <a href="{{ route('admin.promotion_management.promo_codes.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back</a>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <dl class="grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
            <div><dt class="text-slate-500">Coupon Code</dt><dd class="font-medium text-slate-900">{{ $promo_code->code }}</dd></div>
            <div><dt class="text-slate-500">Discount Type</dt><dd class="font-medium text-slate-900">{{ ucfirst($promo_code->discount_type) }}</dd></div>
            <div><dt class="text-slate-500">Discount</dt><dd class="font-medium text-slate-900">{{ $promo_code->discount_type === 'percentage' ? number_format($promo_code->discount_value, 2) . '%' : '$' . number_format($promo_code->discount_value, 2) }}</dd></div>
            <div><dt class="text-slate-500">Minimum Order Amount</dt><dd class="font-medium text-slate-900">${{ number_format($promo_code->min_order_amount, 2) }}</dd></div>
            <div><dt class="text-slate-500">Max Discount Amount</dt><dd class="font-medium text-slate-900">{{ $promo_code->max_discount_amount !== null ? '$' . number_format($promo_code->max_discount_amount, 2) : 'N/A' }}</dd></div>
            <div><dt class="text-slate-500">Single User Limit</dt><dd class="font-medium text-slate-900">{{ $promo_code->per_user_limit ?? 'N/A' }}</dd></div>
            <div><dt class="text-slate-500">Start</dt><dd class="font-medium text-slate-900">{{ $promo_code->starts_at?->format('M d, Y H:i') }}</dd></div>
            <div><dt class="text-slate-500">End</dt><dd class="font-medium text-slate-900">{{ $promo_code->ends_at?->format('M d, Y H:i') }}</dd></div>
            <div><dt class="text-slate-500">Status</dt><dd class="font-medium text-slate-900">{{ $promo_code->is_active ? 'Active' : 'Inactive' }}</dd></div>
            <div><dt class="text-slate-500">Applicable Shops</dt><dd class="font-medium text-slate-900">{{ $promo_code->sellers->count() ? $promo_code->sellers->pluck('shop_name')->implode(', ') : 'All shops' }}</dd></div>
        </dl>
    </div>
</x-admin-layout>
