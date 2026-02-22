<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Customers', 'url' => route('admin.customers.index')],
        ['label' => 'Edit'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Customer</h1>
        <p class="text-gray-600 mt-2">Update customer profile and addresses.</p>
    </div>

    <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-6xl">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input label="Full Name" name="name" type="text" :value="old('name', $customer->name)" placeholder="Customer name" required />
                <x-form-input label="Phone" name="phone" type="text" :value="old('phone', $customer->phone)" placeholder="Phone number" />
                <x-form-input label="Email" name="email" type="email" :value="old('email', $customer->email)" placeholder="Email address" />
                <div>
                    <input type="hidden" name="is_active" value="0">
                    <x-checkbox name="is_active" label="Active" :checked="old('is_active', $customer->is_active)" />
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 p-4">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-slate-900">Addresses</h2>
                    <button type="button" id="addAddressBtn" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700">Add Address</button>
                </div>

                <div id="addressRows" class="space-y-3"></div>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Update Customer
                </button>
                <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-900 rounded-lg font-medium hover:bg-gray-300 transition">
                    <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>

    @php
        $existingAddresses = old('addresses', $customer->addresses->map(fn($a) => [
            'type' => $a->type,
            'address' => $a->address,
            'area' => $a->area,
            'post_code' => $a->post_code,
        ])->values()->all());
    @endphp

    @push('scripts')
    <script>
        (function () {
            const addressRows = document.getElementById('addressRows');
            const addAddressBtn = document.getElementById('addAddressBtn');
            let index = 0;

            const existing = @json($existingAddresses);

            function rowTemplate(i, row = {}) {
                const type = row.type || 'home';
                const address = row.address || '';
                const area = row.area || '';
                const postCode = row.post_code || '';

                return `
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 rounded-lg border border-slate-200 p-3" data-row>
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-slate-600">Type</label>
                            <select name="addresses[${i}][type]" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                <option value="home" ${type === 'home' ? 'selected' : ''}>Home</option>
                                <option value="office" ${type === 'office' ? 'selected' : ''}>Office</option>
                            </select>
                        </div>
                        <div class="md:col-span-5">
                            <label class="mb-1 block text-xs font-semibold text-slate-600">Address</label>
                            <input name="addresses[${i}][address]" value="${address}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Address line" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-slate-600">Area</label>
                            <input name="addresses[${i}][area]" value="${area}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Area" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-slate-600">Post Code</label>
                            <input name="addresses[${i}][post_code]" value="${postCode}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Post code" />
                        </div>
                        <div class="md:col-span-1 flex items-end">
                            <button type="button" class="w-full rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100" data-remove-row>Remove</button>
                        </div>
                    </div>
                `;
            }

            function bindRemoveButtons() {
                addressRows.querySelectorAll('[data-remove-row]').forEach((btn) => {
                    btn.onclick = () => {
                        btn.closest('[data-row]')?.remove();
                    };
                });
            }

            function addRow(row = {}) {
                addressRows.insertAdjacentHTML('beforeend', rowTemplate(index, row));
                index += 1;
                bindRemoveButtons();
            }

            addAddressBtn.addEventListener('click', () => addRow());

            if (Array.isArray(existing) && existing.length) {
                existing.forEach((row) => addRow(row));
            } else {
                addRow({ type: 'home' });
            }
        })();
    </script>
    @endpush
</x-admin-layout>
