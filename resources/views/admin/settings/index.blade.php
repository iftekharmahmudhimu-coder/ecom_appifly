<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Settings'],
    ]" />

    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Admin Settings</h1>
        <p class="text-gray-600 mt-2">Configure your application settings</p>
    </div>

    <!-- Settings Tabs -->
    <div x-data="{ activeTab: 'general' }" class="bg-white rounded-lg shadow-sm border border-gray-200">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-200 px-6">
            <div class="flex gap-8">
                <button @click="activeTab = 'general'" :class="activeTab === 'general' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-700 hover:text-gray-900'" class="px-4 py-4 font-medium transition">
                    General Settings
                </button>
                <button @click="activeTab = 'email'" :class="activeTab === 'email' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-700 hover:text-gray-900'" class="px-4 py-4 font-medium transition">
                    Email Configuration
                </button>
                <button @click="activeTab = 'security'" :class="activeTab === 'security' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-700 hover:text-gray-900'" class="px-4 py-4 font-medium transition">
                    Security
                </button>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
            <!-- General Settings Tab -->
            <div x-show="activeTab === 'general'" x-transition class="space-y-6">
                <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="setting_type" value="general">

                    <div>
                        <label for="app_name" class="block text-sm font-medium text-gray-900 mb-2">Application Name</label>
                        <input type="text" id="app_name" name="app_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" value="{{ config('app.name') }}">
                    </div>

                    <div>
                        <label for="app_url" class="block text-sm font-medium text-gray-900 mb-2">Application URL</label>
                        <input type="url" id="app_url" name="app_url" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" value="{{ config('app.url') }}">
                    </div>

                    <div>
                        <label for="app_description" class="block text-sm font-medium text-gray-900 mb-2">Application Description</label>
                        <textarea id="app_description" name="app_description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Enter application description"></textarea>
                    </div>

                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                        Save Settings
                    </button>
                </form>
            </div>

            <!-- Email Settings Tab -->
            <div x-show="activeTab === 'email'" x-transition class="space-y-6">
                <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="setting_type" value="email">

                    <div>
                        <label for="mail_driver" class="block text-sm font-medium text-gray-900 mb-2">Mail Driver</label>
                        <select id="mail_driver" name="mail_driver" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="smtp" selected>SMTP</option>
                            <option value="sendmail">Sendmail</option>
                            <option value="mailgun">Mailgun</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="mail_host" class="block text-sm font-medium text-gray-900 mb-2">Mail Host</label>
                            <input type="text" id="mail_host" name="mail_host" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" value="{{ config('mail.host') }}">
                        </div>
                        <div>
                            <label for="mail_port" class="block text-sm font-medium text-gray-900 mb-2">Mail Port</label>
                            <input type="number" id="mail_port" name="mail_port" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" value="{{ config('mail.port') }}">
                        </div>
                    </div>

                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                        Save Email Settings
                    </button>
                </form>
            </div>

            <!-- Security Settings Tab -->
            <div x-show="activeTab === 'security'" x-transition class="space-y-6">
                <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="setting_type" value="security">

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-blue-900 mb-2">Security Recommendations</h4>
                        <ul class="text-sm text-blue-800 space-y-1 list-disc pl-5">
                            <li>Keep your application up to date</li>
                            <li>Use strong passwords for all accounts</li>
                            <li>Enable two-factor authentication</li>
                            <li>Regularly backup your database</li>
                        </ul>
                    </div>

                    <div>
                        <label for="app_debug" class="flex items-center cursor-pointer">
                            <input type="checkbox" id="app_debug" name="app_debug" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2 text-sm font-medium text-gray-900">Enable Debug Mode</span>
                        </label>
                        <p class="text-xs text-gray-600 mt-1">⚠️ Only enable for development. Never enable in production.</p>
                    </div>

                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                        Save Security Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
