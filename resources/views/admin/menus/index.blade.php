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
            <table id="menusTable" class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Route/URL</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Permissions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                </tbody>
            </table>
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
                $('#menusTable').DataTable({
                    serverSide: true,
                    processing: true,
                        ajax: "{{ route('admin.menus.index') }}",
                    columns: [
                        {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                        {data: 'name', name: 'name'},
                        {data: 'route_or_url', name: 'route_or_url'},
                        {data: 'permissions', name: 'permissions', orderable: false},
                        {data: 'status', name: 'status', orderable: false},
                        {data: 'action', name: 'action', orderable: false, searchable: false}
                    ],
                    order: [[1, 'asc']],
                    responsive: true,
                    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                });
            });

            function deleteMenu(id) {
                if(confirm('Are you sure you want to delete this menu?')) {
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/admin/menus/' + id;
                    form.innerHTML = '@method("DELETE") @csrf';
                    document.body.appendChild(form);
                    form.submit();
                }
            }
        </script>
    @endpush
</x-admin-layout>
