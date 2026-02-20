<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Sellers', 'url' => route('admin.sellers.index')],
        ['label' => $seller->shop_name],
    ]" />

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $seller->shop_name }}</h1>
            <p class="mt-1 text-sm text-gray-600">Seller profile, status and performance snapshot.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.sellers.edit', $seller) }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Edit</a>
            <a href="{{ route('admin.sellers.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="text-lg font-semibold text-slate-900">Shop Media</h2>
            <div class="mt-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                <div>
                    <p class="mb-2 text-sm font-semibold text-slate-700">Shop Logo</p>
                    <img src="{{ $seller->logo_image_url }}" alt="Shop Logo" class="h-48 w-48 rounded-lg border border-slate-200 object-cover">
                </div>
                <div>
                    <p class="mb-2 text-sm font-semibold text-slate-700">Shop Banner</p>
                    <img src="{{ $seller->banner_image_url }}" alt="Shop Banner" class="h-48 w-full rounded-lg border border-slate-200 object-cover">
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Shop Information</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Shop Name</dt><dd class="font-medium text-slate-900">{{ $seller->shop_name }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Slug</dt><dd class="font-medium text-slate-900">{{ $seller->shop_slug }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Owner</dt><dd class="font-medium text-slate-900">{{ $seller->user?->name ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Commission</dt><dd class="font-medium text-slate-900">{{ $seller->commission_rate }}%</dd></div>
            </dl>

            @if($seller->shop_description)
                <div class="mt-4 border-t border-slate-100 pt-4">
                    <h3 class="text-sm font-semibold text-slate-700">Description</h3>
                    <p class="mt-2 text-sm text-slate-700">{{ $seller->shop_description }}</p>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Status & Performance</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Active</dt><dd><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $seller->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">{{ $seller->is_active ? 'Yes' : 'No' }}</span></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Verified</dt><dd><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $seller->is_verified ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800' }}">{{ $seller->is_verified ? 'Yes' : 'No' }}</span></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Products</dt><dd class="font-medium text-slate-900">{{ $seller->total_products }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Orders</dt><dd class="font-medium text-slate-900">{{ $seller->total_orders }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Earnings</dt><dd class="font-medium text-slate-900">${{ number_format($seller->total_earnings, 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Rating</dt><dd class="font-medium text-slate-900">{{ number_format($seller->rating, 2) }}/5.00</dd></div>
            </dl>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Contact</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Contact Person</dt><dd class="font-medium text-slate-900">{{ $seller->contact_person ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Email</dt><dd class="font-medium text-slate-900">{{ $seller->email ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Phone</dt><dd class="font-medium text-slate-900">{{ $seller->phone ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Address</dt><dd class="font-medium text-slate-900">{{ $seller->address ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">City</dt><dd class="font-medium text-slate-900">{{ $seller->city ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">State</dt><dd class="font-medium text-slate-900">{{ $seller->state ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Postal Code</dt><dd class="font-medium text-slate-900">{{ $seller->postal_code ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Country</dt><dd class="font-medium text-slate-900">{{ $seller->country ?? 'N/A' }}</dd></div>
            </dl>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Banking & Meta</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Account Name</dt><dd class="font-medium text-slate-900">{{ $seller->bank_account_name ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Bank Name</dt><dd class="font-medium text-slate-900">{{ $seller->bank_name ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Account Number</dt><dd class="font-medium text-slate-900">{{ $seller->bank_account_number ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Created</dt><dd class="font-medium text-slate-900">{{ $seller->created_at->format('M d, Y H:i') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Updated</dt><dd class="font-medium text-slate-900">{{ $seller->updated_at->format('M d, Y H:i') }}</dd></div>
            </dl>
        </div>
    </div>
</x-admin-layout>
