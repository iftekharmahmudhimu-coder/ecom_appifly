<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Admin'],
        ['label' => 'Menus', 'url' => route('admin.menus.index')],
        ['label' => $menu->name],
    ]" />

    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $menu->name }}</h1>
                <p class="text-gray-600 mt-2">View and manage menu details</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.menus.edit', $menu) }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    <i data-lucide="Edit" class="w-5 h-5"></i>
                    <span>Edit</span>
                </a>
                <a href="{{ route('admin.menus.index') }}" class="inline-flex items-center gap-2 bg-gray-200 text-gray-900 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    <i data-lucide="ArrowLeft" class="w-5 h-5"></i>
                    <span>Back</span>
                </a>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center gap-3">
            <i data-lucide="CheckCircle" class="w-5 h-5 text-green-600"></i>
            <p class="text-green-800">{{ $message }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Menu Details -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Menu Details</h2>
                
                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Name</label>
                        <p class="mt-1 text-sm text-gray-600">{{ $menu->name }}</p>
                    </div>

                    <!-- Icon -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Icon</label>
                        <p class="mt-1 text-sm text-gray-600">{{ $menu->icon ?? 'None' }}</p>
                    </div>

                    <!-- Route -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Route</label>
                        <p class="mt-1 text-sm text-gray-600">{{ $menu->route ?? 'None' }}</p>
                    </div>

                    <!-- URL -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">URL</label>
                        <p class="mt-1 text-sm text-gray-600">{{ $menu->url ?? 'None' }}</p>
                    </div>

                    <!-- Parent Menu -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Parent Menu</label>
                        <p class="mt-1 text-sm text-gray-600">{{ $menu->parent?->name ?? 'None' }}</p>
                    </div>

                    <!-- Order -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Order</label>
                        <p class="mt-1 text-sm text-gray-600">{{ $menu->order }}</p>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Status</label>
                        <p class="mt-1">
                            @if ($menu->is_active)
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">Active</span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs rounded-full font-medium">Inactive</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Permissions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Permissions</h2>
                
                @if ($menu->permissions->count() > 0)
                    <div class="space-y-2">
                        @foreach ($menu->permissions as $permission)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm text-gray-700">{{ $permission->name }}</span>
                                <form action="{{ route('admin.menus.detach_permission', [$menu, $permission]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Remove</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-600">No permissions assigned. This menu is accessible to all users.</p>
                @endif
            </div>

            <!-- Child Menus -->
            @if ($menu->children->count() > 0)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Sub Menus</h2>
                    
                    <div class="space-y-2">
                        @foreach ($menu->children as $child)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $child->name }}</p>
                                    <p class="text-xs text-gray-600">{{ $child->route ?? $child->url ?? 'No route or URL' }}</p>
                                </div>
                                <a href="{{ route('admin.menus.edit', $child) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="md:col-span-1">
            <!-- Menu Statistics -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistics</h3>
                
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Permissions</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $menu->permissions->count() }}</p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-600">Sub Menus</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $menu->children->count() }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Created</p>
                        <p class="text-sm text-gray-900">{{ $menu->created_at->format('M d, Y H:i') }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Updated</p>
                        <p class="text-sm text-gray-900">{{ $menu->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                
                <div class="space-y-2">
                    <a href="{{ route('admin.menus.edit', $menu) }}" class="block w-full text-center bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition text-sm">
                        Edit Menu
                    </a>
                    
                    <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="block w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm" onclick="return confirm('Are you sure?')">
                            Delete Menu
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
