<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Orders', 'url' => route('admin.orders.index')],
        ['label' => $order->order_number],
    ]" />

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Order {{ $order->order_number }}</h1>
            <p class="mt-1 text-sm text-gray-600">Placed on {{ $order->created_at->format('M d, Y H:i') }}</p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.orders.edit', $order) }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Edit</a>
            <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Order Details</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Order Number</dt><dd class="font-medium text-slate-900">{{ $order->order_number }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Status</dt><dd>
                    @php
                        $statusClass = [
                            'pending' => 'bg-amber-100 text-amber-800',
                            'processing' => 'bg-blue-100 text-blue-800',
                            'shipped' => 'bg-violet-100 text-violet-800',
                            'delivered' => 'bg-emerald-100 text-emerald-800',
                            'cancelled' => 'bg-rose-100 text-rose-800',
                        ][$order->status] ?? 'bg-slate-100 text-slate-800';
                    @endphp
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                </dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Amount</dt><dd class="font-medium text-slate-900">{{ $order->currency }} {{ number_format($order->total_amount, 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Sub Total</dt><dd class="font-medium text-slate-900">{{ $order->currency }} {{ number_format($order->sub_total ?? $order->total_amount, 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Manual Discount</dt><dd class="font-medium text-slate-900">- {{ $order->currency }} {{ number_format($order->manual_discount_amount ?? 0, 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Promo Code</dt><dd class="font-medium text-slate-900">{{ $order->promo_code ?: 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Promo Discount</dt><dd class="font-medium text-slate-900">- {{ $order->currency }} {{ number_format($order->promo_discount_amount ?? 0, 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Tax Amount</dt><dd class="font-medium text-slate-900">{{ $order->currency }} {{ number_format($order->tax_amount ?? 0, 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Payment</dt><dd class="font-medium text-slate-900">{{ $order->payment_method }}</dd></div>
            </dl>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Customer</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Name</dt><dd class="font-medium text-slate-900">{{ $order->user?->name ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Email</dt><dd class="font-medium text-slate-900">{{ $order->user?->email ?? 'N/A' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Created</dt><dd class="font-medium text-slate-900">{{ $order->created_at->format('M d, Y H:i') }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Updated</dt><dd class="font-medium text-slate-900">{{ $order->updated_at->format('M d, Y H:i') }}</dd></div>
            </dl>
        </div>

        @if($order->items->count() > 0)
            <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Order Items</h2>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-slate-500">Product</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-slate-500">SKU</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-slate-500">Color</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold uppercase text-slate-500">Size</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold uppercase text-slate-500">Qty</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold uppercase text-slate-500">Unit Price</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold uppercase text-slate-500">Line Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-4 py-2 text-sm font-medium text-slate-800">{{ $item->product_name }}</td>
                                    <td class="px-4 py-2 text-sm text-slate-600">{{ $item->sku ?: '-' }}</td>
                                    <td class="px-4 py-2 text-sm text-slate-600">{{ $item->color_name ?: '-' }}</td>
                                    <td class="px-4 py-2 text-sm text-slate-600">{{ $item->size_name ?: '-' }}</td>
                                    <td class="px-4 py-2 text-right text-sm text-slate-700">{{ $item->quantity }}</td>
                                    <td class="px-4 py-2 text-right text-sm text-slate-700">{{ $order->currency }} {{ number_format($item->unit_price, 2) }}</td>
                                    <td class="px-4 py-2 text-right text-sm font-semibold text-slate-800">{{ $order->currency }} {{ number_format($item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if($order->notes)
            <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Notes</h2>
                <p class="mt-3 text-sm text-slate-700">{{ $order->notes }}</p>
            </div>
        @endif
    </div>
</x-admin-layout>
