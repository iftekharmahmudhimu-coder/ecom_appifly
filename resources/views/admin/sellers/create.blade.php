<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Sellers', 'url' => route('admin.sellers.index')],
        ['label' => 'Create'],
    ]" />

    <div class="max-w-5xl">
        <h1 class="text-3xl font-bold text-gray-900">Create Seller</h1>
        <p class="mt-1 text-sm text-gray-600">Create a seller profile and connect it to a user account.</p>

        <form action="{{ route('admin.sellers.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="user_id" class="mb-1 block text-sm font-semibold text-slate-700">User <span class="text-red-600">*</span></label>
                    <select id="user_id" name="user_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                        <option value="">Select user</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="shop_name" class="mb-1 block text-sm font-semibold text-slate-700">Shop Name <span class="text-red-600">*</span></label>
                    <input id="shop_name" name="shop_name" type="text" required value="{{ old('shop_name') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <div>
                    <label for="address" class="mb-1 block text-sm font-semibold text-slate-700">Address</label>
                    <input id="address" name="address" type="text" value="{{ old('address') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <div class="md:col-span-2">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <div class="mb-2 h-48 w-48 overflow-hidden rounded-lg border border-slate-300 bg-slate-100">
                                <img id="logo_preview" src="{{ \App\Services\FileUploadService::getFileUrl() }}" alt="Shop logo preview" class="h-full w-full object-cover">
                            </div>
                            <label for="logo_file" class="mb-1 block text-sm font-semibold text-slate-700">Shop logo (Ratio 1:1) <span class="text-red-600">*</span></label>
                            <input id="logo_file" name="logo_file" type="file" required accept=".jpg,.jpeg,.png,.webp" class="block w-full text-sm text-slate-700">
                        </div>

                        <div>
                            <div class="mb-2 h-48 w-full overflow-hidden rounded-lg border border-slate-300 bg-slate-100 md:h-48">
                                <img id="banner_preview" src="{{ \App\Services\FileUploadService::getFileUrl() }}" alt="Shop banner preview" class="h-full w-full object-cover">
                            </div>
                            <label for="banner_file" class="mb-1 block text-sm font-semibold text-slate-700">Shop banner ratio 4:1 (2000 x 500 px) <span class="text-red-600">*</span></label>
                            <input id="banner_file" name="banner_file" type="file" required accept=".jpg,.jpeg,.png,.webp" class="block w-full text-sm text-slate-700">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="commission_rate" class="mb-1 block text-sm font-semibold text-slate-700">Commission Rate (%)</label>
                    <input id="commission_rate" name="commission_rate" type="number" step="0.01" min="0" max="100" value="{{ old('commission_rate', 5) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>

                <div class="md:col-span-2">
                    <label for="shop_description" class="mb-1 block text-sm font-semibold text-slate-700">Description</label>
                    <textarea id="shop_description" name="shop_description" rows="3" placeholder="Enter Description" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">{{ old('shop_description') }}</textarea>
                </div>

                <div>
                    <label for="contact_person" class="mb-1 block text-sm font-semibold text-slate-700">Contact Person</label>
                    <input id="contact_person" name="contact_person" type="text" value="{{ old('contact_person') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="phone" class="mb-1 block text-sm font-semibold text-slate-700">Phone</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="city" class="mb-1 block text-sm font-semibold text-slate-700">City</label>
                    <input id="city" name="city" type="text" value="{{ old('city') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="state" class="mb-1 block text-sm font-semibold text-slate-700">State</label>
                    <input id="state" name="state" type="text" value="{{ old('state') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="postal_code" class="mb-1 block text-sm font-semibold text-slate-700">Postal Code</label>
                    <input id="postal_code" name="postal_code" type="text" value="{{ old('postal_code') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="country" class="mb-1 block text-sm font-semibold text-slate-700">Country</label>
                    <input id="country" name="country" type="text" value="{{ old('country') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="bank_account_name" class="mb-1 block text-sm font-semibold text-slate-700">Bank Account Name</label>
                    <input id="bank_account_name" name="bank_account_name" type="text" value="{{ old('bank_account_name') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="bank_name" class="mb-1 block text-sm font-semibold text-slate-700">Bank Name</label>
                    <input id="bank_name" name="bank_name" type="text" value="{{ old('bank_name') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
                <div>
                    <label for="bank_account_number" class="mb-1 block text-sm font-semibold text-slate-700">Bank Account Number</label>
                    <input id="bank_account_number" name="bank_account_number" type="text" value="{{ old('bank_account_number') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                Active
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Create Seller</button>
                <a href="{{ route('admin.sellers.index') }}" class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        const readPreview = (inputId, previewId) => {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            if (!input || !preview) return;

            input.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = (e) => {
                    preview.src = e.target?.result;
                };
                reader.readAsDataURL(file);
            });
        };

        readPreview('logo_file', 'logo_preview');
        readPreview('banner_file', 'banner_preview');
    </script>
</x-admin-layout>
