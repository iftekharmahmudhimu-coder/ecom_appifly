@extends('layouts.app')

@section('title', 'Manage Permissions')

@section('content')
<div class="min-h-screen bg-gray-100 p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Permissions Management</h1>
                    <p class="text-gray-600 mt-2">Manage all system permissions and roles</p>
                </div>
                <div class="space-x-2 flex">
                    <a href="{{ route('admin.permissions.scan') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-search mr-2"></i>Scan Controllers
                    </a>
                    <a href="{{ route('admin.permissions.refresh') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-sync mr-2"></i>Refresh
                    </a>
                </div>
            </div>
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

        <!-- Tabs -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="border-b border-gray-200">
                <nav class="flex -mb-px">
                    <a href="{{ route('admin.permissions.index') }}" class="py-4 px-6 border-b-2 border-blue-600 text-blue-600 font-medium text-sm">
                        <i class="fas fa-key mr-2"></i>All Permissions
                    </a>
                    <a href="{{ route('admin.permissions.roles') }}" class="py-4 px-6 border-b-2 border-transparent text-gray-600 font-medium text-sm hover:text-gray-900">
                        <i class="fas fa-user-shield mr-2"></i>Roles & Permissions
                    </a>
                </nav>
            </div>

            <div class="p-6">
                <!-- Permissions Stats -->
                <div class="grid grid-cols-4 gap-4 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <div class="text-2xl font-bold text-blue-600">{{ count($groupedPermissions) }}</div>
                        <div class="text-sm text-gray-600">Resource Groups</div>
                    </div>
                </div>

                <!-- Permissions Table -->
                <div class="overflow-x-auto">
                    <table id="permissionsTable" class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Permission Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Resource</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        $(function() {
            $('#permissionsTable').DataTable({
                serverSide: true,
                processing: true,
                ajax: "{{ route('admin.permissions.getData') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'name', name: 'name'},
                    {data: 'description', name: 'description'},
                    {data: 'resource', name: 'resource', orderable: false},
                    {data: 'status', name: 'status', orderable: false}
                ],
                order: [[1, 'asc']],
                responsive: true,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            });
        });
    </script>
@endpush
@endsection
