<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Menus'],
    ]" />

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Menu Management</h1>
            <p class="text-gray-600 mt-2">Manage dynamic menus and permission mapping</p>
        </div>
        <a href="{{ route('admin.menus.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
            <i data-lucide="plus" class="w-5 h-5 mr-2"></i>
            Create Menu
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
            {{ $message }}
        </div>
    @endif

    @if ($message = Session::get('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
            {{ $message }}
        </div>
    @endif

    <x-admin-datatable title="All Menus" id="menusTable"
        data-url="{{ route('admin.menus.index') }}"
        data-columns='[{"data":"DT_RowIndex","orderable":false,"searchable":false},{"data":"name"},{"data":"icon"},{"data":"permissions","orderable":false,"searchable":false},{"data":"status","orderable":false,"searchable":false},{"data":"action","orderable":false,"searchable":false}]'
        data-order='[[1,"asc"]]'
    >
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">#</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Icon</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Permissions</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
    </x-admin-datatable>
</x-admin-layout>

@push('scripts')
    <script>
        function deleteMenu(id) {
            if (confirm('Are you sure you want to delete this menu?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/menus/${id}`;
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endpush
