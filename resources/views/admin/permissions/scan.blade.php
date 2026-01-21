@extends('layouts.app')

@section('title', 'Scan Controllers')

@section('content')
<div class="min-h-screen bg-gray-100 p-6">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.permissions.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">
                <i class="fas fa-chevron-left mr-2"></i>Back to Permissions
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Scan Controllers</h1>
            <p class="text-gray-600 mt-2">Review available permissions from all controllers</p>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="text-2xl font-bold text-blue-600">{{ count($availablePermissions) }}</div>
                <div class="text-sm text-gray-600">Available in Code</div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="text-2xl font-bold text-green-600">{{ count($existingPermissions) }}</div>
                <div class="text-sm text-gray-600">In Database</div>
            </div>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="text-2xl font-bold text-yellow-600">{{ count($newPermissions) }}</div>
                <div class="text-sm text-gray-600">New (Not in DB)</div>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="text-2xl font-bold text-red-600">{{ count($obsoletePermissions) }}</div>
                <div class="text-sm text-gray-600">Obsolete (Not in Code)</div>
            </div>
        </div>

        <!-- Sync Action -->
        @if (count($newPermissions) > 0 || count($obsoletePermissions) > 0)
            <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-yellow-800">Database out of sync with code</p>
                        <p class="text-sm text-yellow-700 mt-1">{{ count($newPermissions) }} new permission(s) and {{ count($obsoletePermissions) }} obsolete permission(s) found</p>
                    </div>
                    <form action="{{ route('admin.permissions.refresh') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700 transition">
                            <i class="fas fa-sync mr-2"></i>Sync Now
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                <p class="text-green-800">
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong>Everything is in sync!</strong> Database matches code.
                </p>
            </div>
        @endif

        <!-- Permissions Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- New Permissions -->
            @if (count($newPermissions) > 0)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-yellow-100 border-b border-yellow-200 p-4">
                        <h3 class="font-bold text-yellow-800">
                            <i class="fas fa-plus-circle mr-2"></i>New Permissions ({{ count($newPermissions) }})
                        </h3>
                    </div>
                    <div class="p-4 max-h-96 overflow-y-auto">
                        <div class="space-y-2">
                            @foreach ($newPermissions as $name => $permission)
                                <div class="p-3 bg-yellow-50 border border-yellow-200 rounded">
                                    <div class="font-mono text-sm font-semibold text-gray-800">{{ $permission['name'] }}</div>
                                    <div class="text-xs text-gray-600 mt-1">{{ $permission['description'] }}</div>
                                    <div class="text-xs text-gray-500 mt-2">
                                        <i class="fas fa-code mr-1"></i>
                                        {{ $permission['controller'] }}::{{ $permission['method'] }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Obsolete Permissions -->
            @if (count($obsoletePermissions) > 0)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-red-100 border-b border-red-200 p-4">
                        <h3 class="font-bold text-red-800">
                            <i class="fas fa-trash-alt mr-2"></i>Obsolete Permissions ({{ count($obsoletePermissions) }})
                        </h3>
                    </div>
                    <div class="p-4 max-h-96 overflow-y-auto">
                        <div class="space-y-2">
                            @foreach ($obsoletePermissions as $permissionName)
                                <div class="p-3 bg-red-50 border border-red-200 rounded">
                                    <div class="font-mono text-sm font-semibold text-gray-800">{{ $permissionName }}</div>
                                    <div class="text-xs text-gray-600 mt-1">This permission no longer exists in any controller</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- All Available Permissions -->
        <div class="mt-6 bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-100 border-b border-blue-200 p-4">
                <h3 class="font-bold text-blue-800">
                    <i class="fas fa-list mr-2"></i>All Available Permissions ({{ count($availablePermissions) }})
                </h3>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($availablePermissions as $name => $permission)
                        <div class="p-3 bg-gray-50 border border-gray-200 rounded hover:shadow transition">
                            <div class="font-mono text-sm font-semibold text-gray-800">{{ $permission['name'] }}</div>
                            <div class="text-xs text-gray-600 mt-1">{{ $permission['description'] }}</div>
                            <div class="text-xs text-gray-500 mt-2 flex gap-2 flex-wrap">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                    {{ $permission['action'] }}
                                </span>
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded">
                                    {{ $permission['resource'] }}
                                </span>
                            </div>
                            @if (in_array($permission['name'], $existingPermissions))
                                <div class="text-xs text-green-700 mt-2">
                                    <i class="fas fa-check-circle mr-1"></i>In Database
                                </div>
                            @else
                                <div class="text-xs text-yellow-700 mt-2">
                                    <i class="fas fa-exclamation-circle mr-1"></i>Not in Database
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
