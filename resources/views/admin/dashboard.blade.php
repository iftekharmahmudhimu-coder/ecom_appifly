<x-admin-layout>
    <x-breadcrumb :items="[
        ['label' => 'Dashboard'],
    ]" />

    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-2">Welcome back! Here's what's happening with your store today.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-admin-stat-card 
            title="Total Users" 
            value="{{ $totalUsers }}" 
            icon="M12 4.354a4 4 0 110 8.646 4 4 0 010-8.646M3 20.394A9.963 9.963 0 0112 21c4.6 0 8.756-2.688 10.946-6.606"
            trend="{{ $trendUsers }}"
            bgColor="bg-blue-50"
        />
        
        <x-admin-stat-card 
            title="Total Orders" 
            value="{{ $totalOrders }}" 
            icon="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
            trend="{{ $trendOrders }}"
            bgColor="bg-green-50"
        />
        
        <x-admin-stat-card 
            title="Total Revenue" 
            value="{{ $totalRevenue }}" 
            icon="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            trend="{{ $trendRevenue }}"
            bgColor="bg-purple-50"
        />
        
        <x-admin-stat-card 
            title="Conversion Rate" 
            value="{{ $conversionRate }}" 
            icon="M13 10V3L4 14h7v7l9-11h-7z"
            trend="{{ $trendConversion }}"
            bgColor="bg-orange-50"
        />
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Orders Overview -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Orders Overview</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-lg border border-gray-200 p-4">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Orders by Status</h4>
                    @if(!empty($ordersByStatus))
                        <div class="space-y-2">
                            @foreach($ordersByStatus as $status => $count)
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">{{ ucfirst($status) }}</span>
                                    <span class="font-semibold text-gray-900">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500">No orders yet.</p>
                    @endif
                </div>

                <div class="rounded-lg border border-gray-200 p-4">
                    <h4 class="text-sm font-semibold text-gray-700 mb-3">Revenue (Last 7 Days)</h4>
                    <div class="space-y-2">
                        @foreach($salesByDay as $day)
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-600">{{ $day['label'] }}</span>
                                <span class="font-semibold text-gray-900">${{ number_format((float) $day['value'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Products</h3>
            <div class="space-y-4">
                @forelse ($topProducts as $product)
                    <div class="flex items-center justify-between pb-4 @if (!$loop->last) border-b @endif">
                        <span class="text-sm text-gray-700">{{ $product['name'] }}</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $product['sales'] }} sales</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No product sales data.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <x-datatable title="Recent Orders" id="ordersTable" class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Order ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Customer</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Amount</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($recentOrders as $order)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $order['id'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $order['customer'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-semibold">{{ $order['amount'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $order['date'] }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if ($order['status'] === 'completed')
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Completed</span>
                        @elseif ($order['status'] === 'processing')
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Processing</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">{{ ucfirst($order['status']) }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('admin.orders.show', $order['order_id']) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">No recent orders found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-datatable>
</x-admin-layout>
