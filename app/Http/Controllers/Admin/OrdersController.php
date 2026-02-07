<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OrdersController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data();
        }

        // prepare view (blade already exists)
        $columns = [
            ['data' => 'order_number', 'name' => 'order_number'],
            ['data' => 'user_name', 'name' => 'user_name'],
            ['data' => 'user_email', 'name' => 'user_email'],
            ['data' => 'total_amount', 'name' => 'total_amount'],
            ['data' => 'status', 'name' => 'status', 'orderable' => false, 'searchable' => false],
            ['data' => 'created_at', 'name' => 'created_at'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.orders.index', [
            'columns' => $columns,
            'url' => route('admin.orders.index'),
            'table_id' => 'ordersTable',
            'server_side' => true,
        ]);
    }

    /**
     * Get orders data for DataTable.
     */
    public function get_data()
    {
        $orders = Order::with('user')->latest();

        return DataTables::of($orders)
            ->addIndexColumn()
            ->addColumn('order_number', function ($order) {
                return '<a href="' . route('admin.orders.show', $order->id) . '" class="text-indigo-600 hover:text-indigo-900 font-medium">' . $order->order_number . '</a>';
            })
            ->addColumn('user_name', function ($order) {
                return $order->user->name ?? 'N/A';
            })
            ->addColumn('user_email', function ($order) {
                return $order->user->email ?? 'N/A';
            })
            ->addColumn('total_amount', function ($order) {
                return $order->currency . ' ' . number_format($order->total_amount, 2);
            })
            ->addColumn('status', function ($order) {
                $statusColors = [
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'processing' => 'bg-blue-100 text-blue-800',
                    'shipped' => 'bg-purple-100 text-purple-800',
                    'delivered' => 'bg-green-100 text-green-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                ];
                $color = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800';
                return '<span class="px-3 py-1 rounded-full text-xs font-medium ' . $color . '">' . ucfirst($order->status) . '</span>';
            })
            ->addColumn('created_at', function ($order) {
                return $order->created_at->format('M d, Y');
            })
            ->addColumn('action', function ($order) {
                return '<div class="flex items-center gap-2">
                    <a href="' . route('admin.orders.show', $order->id) . '" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">View</a>
                    <a href="' . route('admin.orders.edit', $order->id) . '" class="text-blue-600 hover:text-blue-900 text-sm font-medium">Edit</a>
                    <button onclick="deleteOrder(' . $order->id . ')" class="text-red-600 hover:text-red-900 text-sm font-medium">Delete</button>
                </div>';
            })
            ->rawColumns(['order_number', 'status', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new order.
     */
    public function create()
    {
        $users = User::all();
        return view('admin.orders.create', compact('users'));
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'order_number' => ['required', 'string', 'unique:orders'],
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'payment_method' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            Order::create($validated);
            return redirect()->route('admin.orders.index')
                ->with('success', 'Order created successfully');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to create order: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load('user');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified order.
     */
    public function edit(Order $order)
    {
        $users = User::all();
        return view('admin.orders.edit', compact('order', 'users'));
    }

    /**
     * Update the specified order in storage.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'order_number' => ['required', 'string', 'unique:orders,order_number,' . $order->id],
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'payment_method' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $order->update($validated);
            return redirect()->route('admin.orders.index')
                ->with('success', 'Order updated successfully');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update order: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified order from storage.
     */
    public function destroy(Order $order)
    {
        try {
            $order->delete();
            return redirect()->route('admin.orders.index')
                ->with('success', 'Order deleted successfully');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Failed to delete order: ' . $e->getMessage());
        }
    }

    /**
     * Update order status via AJAX
     */
    public function update_status(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
        ]);

        try {
            $order->update($validated);
            return response()->json([
                'success' => true,
                'message' => 'Order status updated successfully',
                'status' => $order->status,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status: ' . $e->getMessage(),
            ], 500);
        }
    }
}
