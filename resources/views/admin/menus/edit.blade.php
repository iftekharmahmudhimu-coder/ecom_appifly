<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Admin'],
        ['label' => 'Menus', 'url' => route('admin.menus.index')],
        ['label' => 'Edit'],
    ]" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit Menu: {{ $menu->name }}</h1>
        <p class="text-gray-600 mt-2">Update menu properties and permissions</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
            <h3 class="font-semibold text-red-900 mb-2">Validation Errors</h3>
            <ul class="list-disc list-inside space-y-1 text-sm text-red-800">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Menu Name -->
                <div>
                    <x-form-label for="name" :value="__('Menu Name')" />
                    <x-form-input 
                        id="name" 
                        name="name" 
                        type="text" 
                        :value="old('name', $menu->name)"
                        required 
                        placeholder="e.g., Dashboard"
                    />
                </div>

                <!-- Menu Icon -->
                <div>
                    <x-form-label for="icon" :value="__('Icon (Lucide)')" />
                    <x-form-input 
                        id="icon" 
                        name="icon" 
                        type="text" 
                        :value="old('icon', $menu->icon)"
                        placeholder="e.g., LayoutDashboard"
                    />
                </div>

                <!-- Route Name -->
                <div>
                    <x-form-label for="route" :value="__('Route Name')" />
                    <x-form-input 
                        id="route" 
                        name="route" 
                        type="text" 
                        :value="old('route', $menu->route)"
                        placeholder="e.g., admin.dashboard"
                    />
                </div>

                <!-- URL -->
                <div>
                    <x-form-label for="url" :value="__('URL')" />
                    <x-form-input 
                        id="url" 
                        name="url" 
                        type="url" 
                        :value="old('url', $menu->url)"
                        placeholder="https://example.com"
                    />
                </div>

                <!-- Parent Menu -->
                <div>
                    <x-form-label for="parent_id" :value="__('Parent Menu')" />
                    <select id="parent_id" name="parent_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                        <option value="">-- No Parent (Main Menu) --</option>
                        @foreach ($parentMenus as $parentMenu)
                            <option value="{{ $parentMenu->id }}" @selected(old('parent_id', $menu->parent_id) == $parentMenu->id)>
                                {{ $parentMenu->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Order -->
                <div>
                    <x-form-label for="order" :value="__('Order')" />
                    <x-form-input 
                        id="order" 
                        name="order" 
                        type="number" 
                        :value="old('order', $menu->order)"
                    />
                </div>

                <!-- Is Active -->
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $menu->is_active))
                        class="w-4 h-4 border-gray-300 rounded focus:ring-indigo-500">
                    <x-form-label for="is_active" :value="__('Active')" />
                </div>
            </div>

            <!-- Permissions -->
            <div>
                <x-form-label :value="__('Permissions')" />
                <p class="text-sm text-gray-600 mb-3">Select which permissions can access this menu (leave empty for public)</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach ($permissions as $permission)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                @if (in_array($permission->id, old('permissions', $selectedPermissions))) checked @endif
                                class="w-4 h-4 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="text-sm text-gray-700">{{ $permission->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex gap-3 pt-6 border-t border-gray-200">
                <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    <i data-lucide="Save" class="w-4 h-4"></i>
                    <span>Update Menu</span>
                </button>
                <a href="{{ route('admin.menus.index') }}" class="inline-flex items-center gap-2 bg-gray-200 text-gray-900 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    <i data-lucide="X" class="w-4 h-4"></i>
                    <span>Cancel</span>
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
