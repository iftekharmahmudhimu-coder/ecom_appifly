<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Business Setup'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Business Setup</h1>
        <p class="mt-2 text-gray-600">Configure website identity, currency behavior, contact details, and footer media.</p>
    </div>

    @php($media = $settings['media'] ?? [])

    <form method="POST" action="{{ route('admin.business_settings.setup.update') }}" enctype="multipart/form-data" class="space-y-6 max-w-6xl">
        @csrf
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input label="Website Name" name="website_name" :value="$settings['website_name'] ?? ''" placeholder="Enter Website Name" />
                <x-form-input label="Website Title" name="website_title" :value="$settings['website_title'] ?? ''" placeholder="Ready eCommerce" />
                <x-form-input label="Default Currency" name="default_currency" type="select" required>
                    @php($selectedCurrency = $settings['default_currency'] ?? 'USD ($)')
                    @if(($currencies ?? collect())->isEmpty())
                        <option value="{{ $selectedCurrency }}" selected>{{ $selectedCurrency }}</option>
                    @else
                        @foreach($currencies as $currency)
                            <option value="{{ $currency['value'] }}" @selected($selectedCurrency === $currency['value'])>
                                {{ $currency['name'] }} ({{ $currency['symbol'] }})
                            </option>
                        @endforeach
                    @endif
                </x-form-input>
                <x-form-input label="Currency Position" name="currency_position" type="select" required>
                    <option value="prefix" @selected(($settings['currency_position'] ?? 'prefix') === 'prefix')>Prefix</option>
                    <option value="suffix" @selected(($settings['currency_position'] ?? 'prefix') === 'suffix')>Suffix</option>
                </x-form-input>
            </div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <div class="mb-2 h-20 overflow-hidden rounded border border-slate-300 bg-slate-100">
                        <img id="logo_preview" src="{{ \App\Services\FileUploadService::getFileUrl($media['logo'] ?? null) }}" alt="Logo" class="h-full w-full object-contain">
                    </div>
                    <x-form-input id="logo" label="Logo Ratio 4:1 (200x50)" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp,.svg" />
                </div>
                <div>
                    <div class="mb-2 h-20 overflow-hidden rounded border border-slate-300 bg-slate-100">
                        <img id="favicon_preview" src="{{ \App\Services\FileUploadService::getFileUrl($media['favicon'] ?? null) }}" alt="Favicon" class="h-full w-full object-contain">
                    </div>
                    <x-form-input id="favicon" label="Favicon (300x300)" name="favicon" type="file" accept=".jpg,.jpeg,.png,.webp,.svg,.ico" />
                </div>
                <div>
                    <div class="mb-2 h-20 overflow-hidden rounded border border-slate-300 bg-slate-100">
                        <img id="app_logo_preview" src="{{ \App\Services\FileUploadService::getFileUrl($media['app_logo'] ?? null) }}" alt="App logo" class="h-full w-full object-contain">
                    </div>
                    <x-form-input id="app_logo" label="App Logo (300x300)" name="app_logo" type="file" accept=".jpg,.jpeg,.png,.webp,.svg" />
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="mb-3 text-xl font-semibold">Others Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-form-input label="Mobile Number" name="mobile_number" :value="$settings['mobile_number'] ?? ''" />
                <x-form-input label="Email Address" name="email_address" type="email" :value="$settings['email_address'] ?? ''" />
                <x-form-input label="Address" name="address" :value="$settings['address'] ?? ''" />
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-xl font-semibold">Download App Link</h3>
                <input type="hidden" name="show_download_app" value="0">
                <x-checkbox name="show_download_app" label="Show/Hide Website Navigation Download App" :checked="(bool) ($settings['show_download_app'] ?? true)" value="1" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input label="Google PlayStore App Link" name="playstore_link" :value="$settings['playstore_link'] ?? ''" />
                <x-form-input label="Apple Store App Link" name="apple_store_link" :value="$settings['apple_store_link'] ?? ''" />
            </div>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                Save and Update
            </button>
            <a href="{{ route('admin.business_settings.setup') }}" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-900 rounded-lg font-medium hover:bg-gray-300 transition">
                <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                Cancel
            </a>
        </div>
    </form>

    <script>
        const bindPreview = (inputId, previewId) => {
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
        bindPreview('logo', 'logo_preview');
        bindPreview('favicon', 'favicon_preview');
        bindPreview('app_logo', 'app_logo_preview');
    </script>
</x-admin-layout>
