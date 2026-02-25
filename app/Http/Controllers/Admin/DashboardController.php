<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $data = $this->get_data();
        return view('admin.dashboard', $data);
    }

    /**
     * Get dashboard statistics and data.
     */
    public function get_data()
    {
        // Get total users
        $totalUsers = User::count();

        // Get total orders (mock data - replace with real Order model when created)
        $totalOrders = rand(850, 900);

        // Get total revenue (mock data - replace with real calculation)
        $totalRevenue = '$' . number_format(rand(40000, 50000), 2);

        // Get conversion rate (mock data - replace with real calculation)
        $conversionRate = number_format(rand(300, 350) / 100, 2) . '%';

        // Get trending values
        $trendUsers = rand(5, 20);
        $trendOrders = rand(5, 15);
        $trendRevenue = rand(10, 30);
        $trendConversion = '-' . rand(1, 5);

        // Get recent orders data (mock data for now)
        $recentOrders = [
            [
                'id' => '#12345',
                'customer' => 'John Doe',
                'amount' => '$299.99',
                'date' => 'Jan 18, 2026',
                'status' => 'completed',
            ],
            [
                'id' => '#12346',
                'customer' => 'Jane Smith',
                'amount' => '$149.99',
                'date' => 'Jan 17, 2026',
                'status' => 'processing',
            ],
            [
                'id' => '#12347',
                'customer' => 'Mike Johnson',
                'amount' => '$450.00',
                'date' => 'Jan 16, 2026',
                'status' => 'pending',
            ],
        ];

        // Get top products (mock data)
        $topProducts = [
            ['name' => 'Product 1', 'sales' => 234],
            ['name' => 'Product 2', 'sales' => 189],
            ['name' => 'Product 3', 'sales' => 156],
            ['name' => 'Product 4', 'sales' => 123],
        ];

        return [
            'totalUsers' => $totalUsers,
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'conversionRate' => $conversionRate,
            'trendUsers' => $trendUsers,
            'trendOrders' => $trendOrders,
            'trendRevenue' => $trendRevenue,
            'trendConversion' => $trendConversion,
            'recentOrders' => $recentOrders,
            'topProducts' => $topProducts,
        ];
    }
}

