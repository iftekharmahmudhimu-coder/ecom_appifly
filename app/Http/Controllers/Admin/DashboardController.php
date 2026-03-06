<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Support\Carbon;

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
        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $prevMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $prevMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();

        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalRevenueValue = (float) Order::sum('total_amount');
        $totalRevenue = '$' . number_format($totalRevenueValue, 2);

        $deliveredOrders = Order::where('status', 'delivered')->count();
        $conversionRateValue = $totalOrders > 0 ? round(($deliveredOrders / $totalOrders) * 100, 2) : 0.00;
        $conversionRate = number_format($conversionRateValue, 2) . '%';

        $usersThisMonth = User::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $usersPrevMonth = User::whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])->count();
        $trendUsers = $this->percentChange($usersThisMonth, $usersPrevMonth);

        $ordersThisMonth = Order::whereBetween('created_at', [$monthStart, $monthEnd])->count();
        $ordersPrevMonth = Order::whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])->count();
        $trendOrders = $this->percentChange($ordersThisMonth, $ordersPrevMonth);

        $revenueThisMonth = (float) Order::whereBetween('created_at', [$monthStart, $monthEnd])->sum('total_amount');
        $revenuePrevMonth = (float) Order::whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])->sum('total_amount');
        $trendRevenue = $this->percentChange($revenueThisMonth, $revenuePrevMonth);

        $deliveredThisMonth = Order::whereBetween('created_at', [$monthStart, $monthEnd])->where('status', 'delivered')->count();
        $deliveredPrevMonth = Order::whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])->where('status', 'delivered')->count();
        $conversionThisMonth = $ordersThisMonth > 0 ? ($deliveredThisMonth / $ordersThisMonth) * 100 : 0;
        $conversionPrevMonth = $ordersPrevMonth > 0 ? ($deliveredPrevMonth / $ordersPrevMonth) * 100 : 0;
        $trendConversion = $this->percentChange($conversionThisMonth, $conversionPrevMonth);

        $recentOrders = Order::with('user')
            ->latest()
            ->limit(10)
            ->get()
            ->map(function (Order $order) {
                $currency = $order->currency ?: 'USD';
                return [
                    'order_id' => $order->id,
                    'id' => '#' . ($order->order_number ?: $order->id),
                    'customer' => $order->user?->name ?: 'Guest',
                    'amount' => $currency . ' ' . number_format((float) $order->total_amount, 2),
                    'date' => $order->created_at?->format('M d, Y') ?: '-',
                    'status' => (string) $order->status,
                ];
            })
            ->all();

        $topProducts = OrderItem::query()
            ->selectRaw('COALESCE(product_name, "Unknown Product") as name, SUM(quantity) as sales')
            ->groupBy('product_name')
            ->orderByDesc('sales')
            ->limit(5)
            ->get()
            ->map(fn ($item) => ['name' => $item->name, 'sales' => (int) $item->sales])
            ->all();

        $ordersByStatus = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $salesByDay = collect(range(6, 0))
            ->map(function (int $daysAgo) {
                $date = Carbon::today()->subDays($daysAgo);
                $amount = (float) Order::whereDate('created_at', $date)->sum('total_amount');
                return [
                    'label' => $date->format('M d'),
                    'value' => $amount,
                ];
            })
            ->all();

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
            'ordersByStatus' => $ordersByStatus,
            'salesByDay' => $salesByDay,
            'activeProducts' => Product::where('is_active', true)->count(),
            'activeSellers' => Seller::where('is_active', true)->count(),
        ];
    }

    private function percentChange(float|int $current, float|int $previous): float
    {
        if ((float) $previous === 0.0) {
            return (float) $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 2);
    }
}

