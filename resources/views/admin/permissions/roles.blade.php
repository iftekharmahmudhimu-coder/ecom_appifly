@extends('layouts.app')

@section('title', 'Roles & Permissions')

@section('content')
<div class="min-h-screen bg-gray-100 p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Manage Roles & Permissions</h1>
            <p class="text-gray-600 mt-2">Assign permissions to roles</p>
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

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button class="text-green-700 hover:text-green-900" onclick="this.parentElement.style.display='none';">×</button>
            </div>
        @endif

        <!-- Main Content -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6">
                <!-- Roles Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach ($roles as $role)
                        <div class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition">
                            <!-- Role Header -->
                            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-4 text-white">
                                <div class="flex justify-between items-center">
                                    <h3 class="text-lg font-bold">{{ ucfirst($role->name) }}</h3>
                                    <a href="{{ route('admin.permissions.edit_role', $role->id) }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1 rounded transition text-sm">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </a>
                                </div>
                                <p class="text-blue-100 text-sm mt-1">
                                    {{ $role->permissions->count() }} permission{{ $role->permissions->count() !== 1 ? 's' : '' }} assigned
                                </p>
                            </div>

                            <!-- Permissions List -->
                            <div class="p-4">
                                @if ($role->permissions->count() > 0)
                                    <div class="space-y-2 max-h-64 overflow-y-auto">
                                        @foreach ($role->permissions as $permission)
                                            <div class="flex items-center justify-between py-1 px-2 bg-gray-50 rounded">
                                                <span class="text-sm font-mono text-gray-700">{{ $permission->name }}</span>
                                                <span class="text-xs text-gray-500">{{ $permission->description ?? '' }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-gray-500 text-sm italic">No permissions assigned</p>
                                @endif
                            </div>

                            <!-- Action -->
                            <div class="bg-gray-50 p-4 border-t border-gray-200">
                                <a href="{{ route('admin.permissions.edit_role', $role->id) }}" class="inline-block w-full text-center py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition text-sm font-medium">
                                    <i class="fas fa-cog mr-1"></i>Manage Permissions
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if ($roles->hasPages())
                    <div class="mt-8">
                        {{ $roles->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Permission Summary -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Available Permissions</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @php
                    $resources = [];
                    foreach ($allPermissions as $perm) {
                        $parts = explode('_', $perm->name);
                        $resource = implode('_', array_slice($parts, 1));
                        if (!isset($resources[$resource])) {
                            $resources[$resource] = 0;
                        }
                        $resources[$resource]++;
                    }
                @endphp
                @foreach ($resources as $resource => $count)
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-4">
                        <div class="text-lg font-bold text-blue-600">{{ $count }}</div>
                        <div class="text-sm text-gray-600 capitalize">{{ str_replace('_', ' ', $resource) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
