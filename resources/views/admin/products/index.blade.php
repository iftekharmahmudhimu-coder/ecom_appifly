<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Products'],
    ]" />

    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Products Management</h1>
            <p class="text-gray-600 mt-2">Manage your product catalog</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
            <i data-lucide="plus" class="w-5 h-5 mr-2"></i>
            Add Product
        </a>
    </div>

    <!-- Products Table -->
    <x-admin-datatable title="All Products" id="productsTable"
        data-url="{{ route('admin.products.index') }}"
        data-columns='[{"data":"DT_RowIndex","orderable":false,"searchable":false},{"data":"name"},{"data":"sku"},{"data":"price"},{"data":"quantity"},{"data":"status","orderable":false},{"data":"created_at"},{"data":"action","orderable":false,"searchable":false}]'
        data-order='[[6,"desc"]]'
    >
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">#</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Product Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">SKU</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Price</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Quantity</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Action</th>
            </tr>
        </thead>
    </x-admin-datatable>

    @push('scripts')
        <script>
            function deleteProduct(id) {
                if(confirm('Are you sure you want to delete this product?')) {
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/admin/products/' + id;
                    form.innerHTML = '@method("DELETE") @csrf';
                    document.body.appendChild(form);
                    form.submit();
                }
            }
        </script>
    @endpush
</x-admin-layout>
