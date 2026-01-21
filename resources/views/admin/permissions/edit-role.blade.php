@extends('layouts.app')

@section('title', 'Edit Role: ' . $role->name)

@section('content')
<div class="min-h-screen bg-gray-100 p-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.permissions.roles') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">
                <i class="fas fa-chevron-left mr-2"></i>Back to Roles
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Edit Role: {{ ucfirst($role->name) }}</h1>
            <p class="text-gray-600 mt-2">Manage permissions for the {{ $role->name }} role</p>
        </div>

        <!-- Alerts -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded">
                <h4 class="font-bold mb-2">Error!</h4>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Main Form -->
        <form action="{{ route('admin.permissions.update-role', $role->id) }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
            @csrf
            @method('PUT')

            <!-- Search Box -->
            <div class="mb-6">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    <input 
                        type="text" 
                        id="permissionSearch"
                        placeholder="Search permissions..." 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>
            </div>

            <!-- Select All / Deselect All -->
            <div class="mb-4 flex gap-2">
                <button type="button" id="selectAll" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition text-sm">
                    Select All
                </button>
                <button type="button" id="deselectAll" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition text-sm">
                    Deselect All
                </button>
            </div>

            <!-- Permissions Grid -->
            <div class="space-y-6" id="permissionsContainer">
                @foreach ($groupedPermissions as $resource => $permissions)
                    <div class="border border-gray-200 rounded-lg overflow-hidden permission-group" data-resource="{{ $resource }}">
                        <!-- Group Header -->
                        <div class="bg-gray-100 px-4 py-3 border-b border-gray-200">
                            <div class="flex items-center gap-3">
                                <input 
                                    type="checkbox" 
                                    class="resource-select"
                                    data-resource="{{ $resource }}"
                                    {{ count(array_intersect($rolePermissions, array_map(function($p) { return $p->id; }, $permissions))) === count($permissions) ? 'checked' : '' }}
                                >
                                <label class="font-semibold text-gray-800 cursor-pointer capitalize">
                                    {{ str_replace('_', ' ', $resource) }}
                                    <span class="text-gray-500 font-normal text-sm">({{ count($permissions) }})</span>
                                </label>
                            </div>
                        </div>

                        <!-- Group Permissions -->
                        <div class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 bg-white">
                            @foreach ($permissions as $permission)
                                <div class="flex items-start gap-3">
                                    <input 
                                        type="checkbox" 
                                        name="permissions[]" 
                                        value="{{ $permission->id }}"
                                        class="mt-1 permission-checkbox"
                                        data-resource="{{ $resource }}"
                                        {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}
                                    >
                                    <div>
                                        <label class="font-mono text-sm text-gray-800 cursor-pointer">
                                            {{ $permission->name }}
                                        </label>
                                        @if ($permission->description)
                                            <p class="text-xs text-gray-500 mt-1">{{ $permission->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Form Actions -->
            <div class="mt-8 flex gap-3 justify-end border-t border-gray-200 pt-6">
                <a href="{{ route('admin.permissions.roles') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>Save Permissions
                </button>
            </div>
        </form>

        <!-- Info Box -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <p class="text-sm text-blue-800">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Note:</strong> Selected permissions will be assigned to the <strong>{{ $role->name }}</strong> role. 
                Users with this role will have access to the selected features.
            </p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllBtn = document.getElementById('selectAll');
        const deselectAllBtn = document.getElementById('deselectAll');
        const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');
        const resourceSelects = document.querySelectorAll('.resource-select');
        const searchInput = document.getElementById('permissionSearch');

        // Select All
        selectAllBtn.addEventListener('click', function(e) {
            e.preventDefault();
            permissionCheckboxes.forEach(cb => cb.checked = true);
            resourceSelects.forEach(rs => rs.checked = true);
        });

        // Deselect All
        deselectAllBtn.addEventListener('click', function(e) {
            e.preventDefault();
            permissionCheckboxes.forEach(cb => cb.checked = false);
            resourceSelects.forEach(rs => rs.checked = false);
        });

        // Resource select updates
        resourceSelects.forEach(rs => {
            rs.addEventListener('change', function() {
                const resource = this.dataset.resource;
                const isChecked = this.checked;
                document.querySelectorAll(`.permission-checkbox[data-resource="${resource}"]`).forEach(cb => {
                    cb.checked = isChecked;
                });
            });
        });

        // Update resource select when individual permissions change
        permissionCheckboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                const resource = this.dataset.resource;
                const resourceCheckboxes = document.querySelectorAll(`.permission-checkbox[data-resource="${resource}"]`);
                const checkedCount = document.querySelectorAll(`.permission-checkbox[data-resource="${resource}"]:checked`).length;
                document.querySelector(`.resource-select[data-resource="${resource}"]`).checked = checkedCount === resourceCheckboxes.length;
            });
        });

        // Search functionality
        searchInput.addEventListener('keyup', function(e) {
            const searchTerm = this.value.toLowerCase();
            const groups = document.querySelectorAll('.permission-group');

            groups.forEach(group => {
                const resource = group.dataset.resource.toLowerCase();
                const permissionLabels = Array.from(group.querySelectorAll('label')).map(l => l.textContent.toLowerCase());
                
                const match = resource.includes(searchTerm) || permissionLabels.some(p => p.includes(searchTerm));
                group.style.display = match ? '' : 'none';
            });
        });
    });
</script>
@endsection
