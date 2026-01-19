<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Admin'],
        ['label' => 'Menus'],
    ]" />

    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Menu Management</h1>
                <p class="text-gray-600 mt-2">Manage dynamic menus and their permissions</p>
            </div>
            <a href="{{ route('admin.menus.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                <i data-lucide="Plus" class="w-5 h-5"></i>
                <span>Create Menu</span>
            </a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center gap-3">
            <i data-lucide="CheckCircle" class="w-5 h-5 text-green-600"></i>
            <p class="text-green-800">{{ $message }}</p>
        </div>
    @endif

    @if ($message = Session::get('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex items-center gap-3">
            <i data-lucide="AlertCircle" class="w-5 h-5 text-red-600"></i>
            <p class="text-red-800">{{ $message }}</p>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Icon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Route</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Parent</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Permissions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($menus as $menu)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                <div class="flex items-center gap-2">
                                    @if ($menu->icon)
                                        <i data-lucide="{{ $menu->icon }}" class="w-4 h-4 text-gray-400"></i>
                                    @endif
                                    {{ $menu->name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $menu->icon ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $menu->route ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $menu->parent?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($menu->permissions as $permission)
                                        <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs rounded">{{ $permission->name }}</span>
                                    @empty
                                        <span class="text-gray-500">Public</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if ($menu->is_active)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">Active</span>
                                @else
                                    <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs rounded-full font-medium">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="text-indigo-600 hover:text-indigo-900">
                                    <i data-lucide="Edit" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i data-lucide="Trash2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @foreach ($menu->children as $child)
                            <tr class="bg-gray-50 hover:bg-gray-100 transition">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900 pl-12">
                                    <div class="flex items-center gap-2">
                                        @if ($child->icon)
                                            <i data-lucide="{{ $child->icon }}" class="w-4 h-4 text-gray-400"></i>
                                        @endif
                                        {{ $child->name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $child->icon ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $child->route ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $menu->name }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse ($child->permissions as $permission)
                                            <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs rounded">{{ $permission->name }}</span>
                                        @empty
                                            <span class="text-gray-500">Public</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if ($child->is_active)
                                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">Active</span>
                                    @else
                                        <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs rounded-full font-medium">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('admin.menus.edit', $child) }}" class="text-indigo-600 hover:text-indigo-900">
                                        <i data-lucide="Edit" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('admin.menus.destroy', $child) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                            <i data-lucide="Trash2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                No menus found. <a href="{{ route('admin.menus.create') }}" class="text-indigo-600 hover:text-indigo-900">Create one</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($menus->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $menus->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
