<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Orders', 'url' => route('admin.orders.index')],
        ['label' => $order->order_number],
    ]" />

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
                    <h1 class="text-3xl font-bold text-slate-900">Order Details</h1>
                    <div class="flex flex-wrap gap-2">
                        {{-- <button type="button" class="btn btn-sm btn-ghost" disabled>
                            <i class="fas fa-barcode mr-2"></i>Attach Product Barcode
                        </button> --}}
                        <a href="{{ route('admin.orders.payment_slip', $order) }}" class="btn btn-sm btn-ghost">
                            <i class="fas fa-download mr-2"></i>Payment Slip
                        </a>
                        <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-sm btn-ghost">
                            <i class="fas fa-file-invoice mr-2"></i>Download Invoice
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 px-6 py-5 md:grid-cols-2">
                    <dl class="space-y-2 text-sm">
                        @php($paymentStatusLabel = ucfirst($order->payment_status ?? ($summary['due_amount'] > 0 ? 'pending' : 'paid')))
                        <div class="flex justify-between"><dt class="text-slate-500">Order ID:</dt><dd class="font-semibold text-slate-900">{{ $order->order_number }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Payment Status:</dt><dd class="font-semibold text-slate-900">{{ $paymentStatusLabel }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Payment Method:</dt><dd class="font-semibold text-slate-900">{{ $order->payment_method }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Payment Reference:</dt><dd class="font-semibold text-slate-900">{{ $order->payment_reference ?: '-' }}</dd></div>
                    </dl>
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-slate-500">Order Status:</dt><dd class="font-semibold text-slate-900">{{ ucfirst($order->status) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Order Date:</dt><dd class="font-semibold text-slate-900">{{ $order->created_at->format('M d, Y') }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Delivery Date:</dt><dd class="font-semibold text-slate-900">-</dd></div>
                    </dl>
                </div>

                <div class="px-3 pb-4">
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs uppercase text-slate-600">
                                <tr>
                                    <th class="px-3 py-3 text-left">SL</th>
                                    <th class="px-3 py-3 text-left">Product</th>
                                    <th class="px-3 py-3 text-left">Shop</th>
                                    <th class="px-3 py-3 text-right">Quantity</th>
                                    <th class="px-3 py-3 text-right">Size</th>
                                    <th class="px-3 py-3 text-right">Color</th>
                                    <th class="px-3 py-3 text-right">Price</th>
                                    <th class="px-3 py-3 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($order->items as $index => $item)
                                    <tr>
                                        <td class="px-3 py-3">{{ $index + 1 }}</td>
                                        <td class="px-3 py-3 font-medium text-slate-900">{{ $item->product_name }}</td>
                                        <td class="px-3 py-3 text-slate-600">{{ $item->product?->seller?->shop_name ?? 'N/A' }}</td>
                                        <td class="px-3 py-3 text-right">{{ $item->quantity }}</td>
                                        <td class="px-3 py-3 text-right">{{ $item->size_name ?: '-' }}</td>
                                        <td class="px-3 py-3 text-right">{{ $item->color_name ?: '-' }}</td>
                                        <td class="px-3 py-3 text-right">${{ number_format((float) $item->unit_price, 2) }}</td>
                                        <td class="px-3 py-3 text-right font-semibold text-slate-900">${{ number_format((float) $item->line_total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="px-6 pb-6">
                    <div class="ml-auto w-full max-w-sm rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">
                        <div class="flex justify-between py-1"><span class="text-slate-600">Sub Total</span><span class="font-medium">${{ number_format($summary['sub_total'], 2) }}</span></div>
                        <div class="flex justify-between py-1"><span class="text-slate-600">Coupon Discount</span><span class="font-medium">-${{ number_format($summary['discount_total'], 2) }}</span></div>
                        <div class="flex justify-between py-1"><span class="text-slate-600">Delivery Charge</span><span class="font-medium">${{ number_format($summary['shipping'], 2) }}</span></div>
                        <div class="flex justify-between py-1"><span class="text-slate-600">VAT</span><span class="font-medium">${{ number_format($summary['vat_amount'], 2) }}</span></div>
                        <div class="flex justify-between py-1"><span class="text-slate-600">GST</span><span class="font-medium">${{ number_format($summary['gst_amount'], 2) }}</span></div>
                        <div class="mt-2 border-t border-slate-300 pt-2 text-base font-bold text-slate-900 flex justify-between"><span>Grand Total</span><span>${{ number_format($summary['grand_total'], 2) }}</span></div>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <h2 class="border-b border-slate-200 px-6 py-4 text-2xl font-bold text-slate-900">Customer Info</h2>
                <div class="grid grid-cols-1 gap-2 px-6 py-4 text-sm md:grid-cols-2">
                    <div class="flex justify-between md:block"><span class="text-slate-500">Name:</span> <span class="font-semibold text-slate-900">{{ $order->user?->name ?? 'N/A' }}</span></div>
                    <div class="flex justify-between md:block"><span class="text-slate-500">Phone:</span> <span class="font-semibold text-slate-900">{{ $order->user?->phone ?? 'N/A' }}</span></div>
                    <div class="flex justify-between md:block"><span class="text-slate-500">Email:</span> <span class="font-semibold text-slate-900">{{ $order->user?->email ?? 'N/A' }}</span></div>
                </div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <h2 class="border-b border-slate-200 px-6 py-4 text-2xl font-bold text-slate-900">Order & Shipping Info</h2>
                <form method="POST" action="{{ route('admin.orders.update_status', $order) }}" class="space-y-4 px-6 py-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-600">Change Order Status</label>
                        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-600">Status Note (Optional)</label>
                        <textarea name="status_note" rows="2" placeholder="Reason for status change" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Update Status</button>
                </form>
                <div class="border-t border-slate-200 px-6 py-4 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Payment Status</span>
                        <span class="font-semibold text-slate-900">{{ ucfirst($order->payment_status ?? ($summary['due_amount'] > 0 ? 'pending' : 'paid')) }}</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.orders.update_payment', $order) }}" class="space-y-4 border-t border-slate-200 px-6 py-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-600">Payment Status</label>
                        <select name="payment_status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach(['pending', 'paid', 'failed', 'refunded'] as $paymentStatus)
                                <option value="{{ $paymentStatus }}" @selected(($order->payment_status ?? 'pending') === $paymentStatus)>{{ ucfirst($paymentStatus) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-600">Payment Reference</label>
                        <input name="payment_reference" type="text" value="{{ old('payment_reference', $order->payment_reference) }}" placeholder="Transaction/reference ID" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <button type="submit" class="w-full btn btn-sm btn-primary">Update Payment</button>
                </form>
                <div class="border-t border-slate-200 px-6 py-4 text-sm">
                    <details open>
                        <summary class="cursor-pointer text-sm font-semibold text-slate-900">Status History</summary>
                        <div class="mt-3 space-y-3">
                            @forelse($order->statusHistories as $history)
                                <div class="rounded-lg border border-slate-200 p-3">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="text-slate-800">
                                            <span class="font-medium">{{ ucfirst($history->previous_status ?? 'new') }}</span>
                                            <span class="mx-1 text-slate-400">-></span>
                                            <span class="font-semibold">{{ ucfirst($history->new_status) }}</span>
                                        </div>
                                        <span class="text-xs text-slate-500">{{ $history->created_at->format('M d, Y h:i A') }}</span>
                                    </div>
                                    <div class="mt-1 text-xs text-slate-500">
                                        By: {{ $history->changedByUser?->name ?? 'System' }}
                                        @if($history->note)
                                            <span class="mx-1">|</span>
                                            Note: {{ $history->note }}
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-slate-500">No status history yet.</p>
                            @endforelse
                        </div>
                    </details>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <h2 class="border-b border-slate-200 px-6 py-4 text-2xl font-bold text-slate-900">Shipping Address</h2>
                <div class="space-y-3 px-6 py-4 text-sm">
                    @php($shippingAddress = $order->customerAddress)
                    <div class="flex justify-between"><span class="text-slate-500">Name:</span><span class="font-semibold text-slate-900">{{ $order->user?->name ?? 'N/A' }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Phone:</span><span class="font-semibold text-slate-900">{{ $order->user?->phone ?? 'N/A' }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Address Type:</span><span class="font-semibold text-slate-900">{{ $shippingAddress?->type ? ucfirst($shippingAddress->type) : '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Area:</span><span class="font-semibold text-slate-900">{{ $shippingAddress?->area ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Post Code:</span><span class="font-semibold text-slate-900">{{ $shippingAddress?->post_code ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Address Line:</span><span class="font-semibold text-slate-900">{{ $shippingAddress?->address ?? ($order->user?->address ?? 'N/A') }}</span></div>
                </div>
            </section>
        </div>
    </div>
</x-admin-layout>
