<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Orders'],
    ]" />

    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Orders Management</h1>
            <p class="text-gray-600 mt-2">Manage and track all orders</p>
        </div>
        <a href="{{ route('admin.orders.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition">
            <i data-lucide="plus" class="w-5 h-5 mr-2"></i>
            New Order
        </a>
    </div>

    <!-- Orders Table -->
    <x-admin-datatable title="All Orders" id="ordersTable"
        data-url="{{ route('admin.orders.index') }}"
        data-columns='[{"data":"order_number"},{"data":"user_name"},{"data":"user_email"},{"data":"total_amount"},{"data":"status","orderable":false,"searchable":false},{"data":"created_at"},{"data":"action","orderable":false,"searchable":false}]'
        data-order='[[5,"desc"]]'
    >
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Order ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Customer Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Amount</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Action</th>
            </tr>
        </thead>
    </x-admin-datatable>

</x-admin-layout>

@push('scripts')
    <script>
        function deleteOrder(id) {
            if (confirm('Are you sure you want to delete this order?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/orders/${id}`;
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
            form.submit();
        }
    }
</script>
@endpush
