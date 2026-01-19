<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Users', 'url' => route('admin.users.index')],
        ['label' => 'Create'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Add New User</h1>
        <p class="text-gray-600 mt-2">Create a new user account</p>
    </div>

    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-2xl">
        @csrf

        <div class="space-y-6">
            <!-- Full Name -->
            <x-form-input
                label="Full Name"
                name="name"
                type="text"
                placeholder="John Doe"
                required
                hint="Enter the user's full name"
            />

            <!-- Email Address -->
            <x-form-input
                label="Email Address"
                name="email"
                type="email"
                placeholder="john@example.com"
                required
                hint="A unique email for login"
            />

            <!-- Password Fields -->
            <div class="grid grid-cols-2 gap-4">
                <x-form-input
                    label="Password"
                    name="password"
                    type="password"
                    placeholder="••••••••"
                    required
                    hint="Minimum 8 characters"
                />

                <x-form-input
                    label="Confirm Password"
                    name="password_confirmation"
                    type="password"
                    placeholder="••••••••"
                    required
                />
            </div>

            <!-- Role -->
            <x-form-input label="Role" name="role" type="select" required hint="Assign a role to the user">
                <option value="">Select a role</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </x-form-input>

            <!-- Action Buttons -->
            <div class="flex gap-4 pt-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Create User
                </button>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-900 rounded-lg font-medium hover:bg-gray-300 transition">
                    <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>

<script>
    lucide.createIcons();
</script>
