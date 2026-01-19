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
            value="1,234" 
            icon="M12 4.354a4 4 0 110 8.646 4 4 0 010-8.646M3 20.394A9.963 9.963 0 0112 21c4.6 0 8.756-2.688 10.946-6.606"
            trend="+12"
            bgColor="bg-blue-50"
        />
        
        <x-admin-stat-card 
            title="Total Orders" 
            value="856" 
            icon="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
            trend="+8"
            bgColor="bg-green-50"
        />
        
        <x-admin-stat-card 
            title="Total Revenue" 
            value="$45.2K" 
            icon="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            trend="+23"
            bgColor="bg-purple-50"
        />
        
        <x-admin-stat-card 
            title="Conversion Rate" 
            value="3.24%" 
            icon="M13 10V3L4 14h7v7l9-11h-7z"
            trend="-2"
            bgColor="bg-orange-50"
        />
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Recent Orders Chart -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Orders Overview</h3>
            <div class="flex items-center justify-center h-64 bg-gray-50 rounded-lg">
                <p class="text-gray-500">Chart will be displayed here</p>
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Products</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-4 border-b">
                    <span class="text-sm text-gray-700">Product 1</span>
                    <span class="text-sm font-semibold text-gray-900">234 sales</span>
                </div>
                <div class="flex items-center justify-between pb-4 border-b">
                    <span class="text-sm text-gray-700">Product 2</span>
                    <span class="text-sm font-semibold text-gray-900">189 sales</span>
                </div>
                <div class="flex items-center justify-between pb-4 border-b">
                    <span class="text-sm text-gray-700">Product 3</span>
                    <span class="text-sm font-semibold text-gray-900">156 sales</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-700">Product 4</span>
                    <span class="text-sm font-semibold text-gray-900">123 sales</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <x-admin-datatable title="Recent Orders">
        <table id="ordersTable" class="min-w-full divide-y divide-gray-200">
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
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">#12345</td>
                    <td class="px-6 py-4 text-sm text-gray-700">John Doe</td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-semibold">$299.99</td>
                    <td class="px-6 py-4 text-sm text-gray-600">Jan 18, 2026</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Completed</span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="#" class="text-indigo-600 hover:text-indigo-900">View</a>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">#12344</td>
                    <td class="px-6 py-4 text-sm text-gray-700">Jane Smith</td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-semibold">$149.99</td>
                    <td class="px-6 py-4 text-sm text-gray-600">Jan 17, 2026</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="#" class="text-indigo-600 hover:text-indigo-900">View</a>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">#12343</td>
                    <td class="px-6 py-4 text-sm text-gray-700">Bob Johnson</td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-semibold">$499.99</td>
                    <td class="px-6 py-4 text-sm text-gray-600">Jan 16, 2026</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Processing</span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="#" class="text-indigo-600 hover:text-indigo-900">View</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </x-admin-datatable>
</x-admin-layout>