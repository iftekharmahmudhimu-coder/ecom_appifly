<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Orders', 'url' => route('admin.orders.index')],
        ['label' => 'Edit'],
    ]" />

    <div class="max-w-4xl">
        <h1 class="text-3xl font-bold text-gray-900">Edit Order</h1>
        <p class="mt-1 text-sm text-gray-600">Update order status, customer, and payment details.</p>

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-6 space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="user_id" class="mb-1 block text-sm font-semibold text-slate-700">Customer <span class="text-red-600">*</span></label>
                    <select id="user_id" name="user_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        <option value="">Select customer</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $order->user_id) == $user->id)>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="order_number" class="mb-1 block text-sm font-semibold text-slate-700">Order Number <span class="text-red-600">*</span></label>
                    <input id="order_number" name="order_number" type="text" required value="{{ old('order_number', $order->order_number) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <div>
                    <label for="status" class="mb-1 block text-sm font-semibold text-slate-700">Status <span class="text-red-600">*</span></label>
                    <select id="status" name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="payment_method" class="mb-1 block text-sm font-semibold text-slate-700">Payment Method <span class="text-red-600">*</span></label>
                    <input id="payment_method" name="payment_method" type="text" required value="{{ old('payment_method', $order->payment_method) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <div>
                    <label for="total_amount" class="mb-1 block text-sm font-semibold text-slate-700">Total Amount <span class="text-red-600">*</span></label>
                    <input id="total_amount" name="total_amount" type="number" step="0.01" min="0" required value="{{ old('total_amount', $order->total_amount) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <div>
                    <label for="currency" class="mb-1 block text-sm font-semibold text-slate-700">Currency <span class="text-red-600">*</span></label>
                    <input id="currency" name="currency" type="text" maxlength="3" required value="{{ old('currency', $order->currency) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 uppercase text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
            </div>

            <div>
                <label for="notes" class="mb-1 block text-sm font-semibold text-slate-700">Notes</label>
                <textarea id="notes" name="notes" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">{{ old('notes', $order->notes) }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Update Order</button>
                <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-admin-layout>
