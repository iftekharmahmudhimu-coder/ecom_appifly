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
            return $this->get_data($request);
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'order_number', 'name' => 'order_number', 'th' => 'Order ID'],
            ['data' => 'user_name', 'name' => 'user_name', 'th' => 'Customer', 'orderable' => false, 'searchable' => false],
            ['data' => 'user_email', 'name' => 'user_email', 'th' => 'Email', 'orderable' => false, 'searchable' => false],
            ['data' => 'total_amount', 'name' => 'total_amount', 'th' => 'Amount'],
            ['data' => 'status', 'name' => 'status', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Date'],
            ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.orders.index', [
            'title' => 'Orders',
            'page_title' => 'Orders Management',
            'breadcrumb' => [
                ['title' => 'Sales'],
                ['title' => 'Orders'],
            ],
            'columns' => $columns,
            'url' => route('admin.orders.get_data'),
            'table_id' => 'orders_table',
            'server_side' => true,
            'order' => [[6, 'desc']],
            'action_button' => '<a href="' . route('admin.orders.create') . '" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">New Order</a>',
        ]);
    }

    /**
     * Get orders data for DataTable.
     */
    public function get_data(Request $request)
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
                    <a href="' . route('admin.orders.show', $order->id) . '" class="inline-flex items-center rounded-md bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100">View</a>
                    <a href="' . route('admin.orders.edit', $order->id) . '" class="inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Edit</a>
                    <form action="' . route('admin.orders.destroy', $order->id) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this order?\')">
                        <input type="hidden" name="_token" value="' . csrf_token() . '">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="inline-flex items-center rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100">Delete</button>
                    </form>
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
        $order->load(['user', 'items.product']);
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

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Order deleted successfully',
                ]);
            }

            return redirect()->route('admin.orders.index')
                ->with('success', 'Order deleted successfully');
        } catch (\Exception $e) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete order: ' . $e->getMessage(),
                ], 500);
            }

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
