<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Users', 'url' => route('admin.users.index')],
        ['label' => 'Edit'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit User</h1>
        <p class="text-gray-600 mt-2">Update user information</p>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 max-w-2xl">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <x-form-input
                label="Full Name"
                name="name"
                type="text"
                :value="$user->name"
                placeholder="John Doe"
                required
                hint="Enter the user's full name"
            />

            <x-form-input
                label="Email Address"
                name="email"
                type="email"
                :value="$user->email"
                placeholder="john@example.com"
                required
                hint="A unique email for login"
            />

            <x-form-input label="Role" name="role" type="select" :value="$current_role" required hint="Assign a role to the user">
                <option value="">Select a role</option>
                @foreach($roles as $role)
                    <option value="{{ $role }}" @selected(old('role', $current_role) === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </x-form-input>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input
                    label="New Password"
                    name="password"
                    type="password"
                    placeholder="Leave blank to keep current"
                    hint="Only fill if you want to change password"
                />

                <x-form-input
                    label="Confirm Password"
                    name="password_confirmation"
                    type="password"
                    placeholder="Confirm new password"
                />
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
                    <i data-lucide="save" class="w-4 h-4 mr-2"></i>
                    Update User
                </button>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-6 py-2 bg-gray-200 text-gray-900 rounded-lg font-medium hover:bg-gray-300 transition">
                    <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                    Cancel
                </a>
            </div>
        </div>
    </form>
</x-admin-layout>
