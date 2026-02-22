<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Sellers', 'url' => route('admin.sellers.index')],
        ['label' => 'Edit'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Seller</h1>
        <p class="mt-2 text-gray-600">Update seller information and status.</p>
    </div>

    <form method="POST" action="{{ route('admin.sellers.update', $seller) }}" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-6xl">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input label="Shop Name" name="shop_name" type="text" :value="old('shop_name', $seller->shop_name)" required placeholder="Enter shop name" />
                <x-form-input label="Address" name="address" type="text" :value="old('address', $seller->address)" placeholder="Enter address" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="mb-2 h-48 w-48 overflow-hidden rounded-lg border border-slate-300 bg-slate-100">
                        <img id="logo_preview" src="{{ $seller->logo_image_url }}" alt="Shop logo preview" class="h-full w-full object-cover">
                    </div>
                    <x-form-input id="logo_file" label="Shop Logo (Ratio 1:1)" name="logo_file" type="file" accept=".jpg,.jpeg,.png,.webp" />
                </div>

                <div>
                    <div class="mb-2 h-48 w-full overflow-hidden rounded-lg border border-slate-300 bg-slate-100">
                        <img id="banner_preview" src="{{ $seller->banner_image_url }}" alt="Shop banner preview" class="h-full w-full object-cover">
                    </div>
                    <x-form-input id="banner_file" label="Shop Banner Ratio 4:1 (2000 x 500 px)" name="banner_file" type="file" accept=".jpg,.jpeg,.png,.webp" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input label="Commission Rate (%)" name="commission_rate" type="number" step="0.01" min="0" max="100" :value="old('commission_rate', $seller->commission_rate)" />
                <x-form-input label="Contact Person" name="contact_person" type="text" :value="old('contact_person', $seller->contact_person)" />
            </div>

            <x-form-input label="Description" name="shop_description" type="textarea" :rows="3" :value="old('shop_description', $seller->shop_description)" placeholder="Enter Description" />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-form-input label="Phone" name="phone" type="text" :value="old('phone', $seller->phone)" />
                <x-form-input label="Email" name="email" type="email" :value="old('email', $seller->email)" />
                <x-form-input label="City" name="city" type="text" :value="old('city', $seller->city)" />
                <x-form-input label="State" name="state" type="text" :value="old('state', $seller->state)" />
                <x-form-input label="Postal Code" name="postal_code" type="text" :value="old('postal_code', $seller->postal_code)" />
                <x-form-input label="Country" name="country" type="text" :value="old('country', $seller->country)" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-form-input label="Bank Account Name" name="bank_account_name" type="text" :value="old('bank_account_name', $seller->bank_account_name)" />
                <x-form-input label="Bank Name" name="bank_name" type="text" :value="old('bank_name', $seller->bank_name)" />
                <x-form-input label="Bank Account Number" name="bank_account_number" type="text" :value="old('bank_account_number', $seller->bank_account_number)" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="hidden" name="is_verified" value="0">
                <x-checkbox name="is_verified" label="Verified" :checked="old('is_verified', $seller->is_verified)" />
                <input type="hidden" name="is_active" value="0">
                <x-checkbox name="is_active" label="Active" :checked="old('is_active', $seller->is_active)" />
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Update Seller
                </button>
                <a href="{{ route('admin.sellers.index') }}" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-900 rounded-lg font-medium hover:bg-gray-300 transition">
                    <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>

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
