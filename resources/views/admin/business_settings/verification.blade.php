<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Business Settings'],
        ['label' => 'Manage Verification'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Verification OTP Settings</h1>
        <p class="mt-2 text-gray-600">Control OTP verification methods and phone validation rules.</p>
    </div>

    <form method="POST" action="{{ route('admin.business_settings.verification.update') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-6xl">
        @csrf
        <div class="space-y-6">
            <div class="rounded-lg border border-gray-200 p-4">
                <h2 class="mb-3 text-2xl font-semibold">Verification</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <input type="hidden" name="customer_registration_otp" value="0">
                        <x-checkbox name="customer_registration_otp" label="Customer Registration OTP Verify" :checked="(bool) ($settings['customer_registration_otp'] ?? false)" value="1" />
                    </div>
                    <div>
                        <input type="hidden" name="verify_on_order" value="0">
                        <x-checkbox name="verify_on_order" label="Must Verify Account on Order Placement" :checked="(bool) ($settings['verify_on_order'] ?? true)" value="1" />
                    </div>
                    <x-form-input label="Register OTP Send / Account Verify Method" name="register_otp_method" type="select" required>
                        <option value="phone" @selected(($settings['register_otp_method'] ?? 'email') === 'phone')>Phone</option>
                        <option value="email" @selected(($settings['register_otp_method'] ?? 'email') === 'email')>Email</option>
                    </x-form-input>
                    <x-form-input label="Forget Password OTP Send Method" name="forgot_otp_method" type="select" required>
                        <option value="phone" @selected(($settings['forgot_otp_method'] ?? 'email') === 'phone')>Phone</option>
                        <option value="email" @selected(($settings['forgot_otp_method'] ?? 'email') === 'email')>Email</option>
                    </x-form-input>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 p-4">
                <h2 class="mb-3 text-2xl font-semibold">Phone Number Validation</h2>
                <input type="hidden" name="registration_phone_required" value="0">
                <x-checkbox name="registration_phone_required" label="Registration Phone Required" :checked="(bool) ($settings['registration_phone_required'] ?? true)" value="1" />
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-form-input label="Minimum Length (without Country Code)" name="phone_min_length" type="number" min="1" step="1" :value="$settings['phone_min_length'] ?? 9" required />
                    <x-form-input label="Maximum Length (without Country Code)" name="phone_max_length" type="number" min="1" step="1" :value="$settings['phone_max_length'] ?? 14" required />
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Save and Update
                </button>
                <a href="{{ route('admin.business_settings.verification') }}" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-900 rounded-lg font-medium hover:bg-gray-300 transition">
                    <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>
