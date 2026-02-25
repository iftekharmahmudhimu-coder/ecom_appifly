<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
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
            'table_id' => 'orders-table',
            'url' => route('admin.orders.get_data'),
            'breadcrumb' => [
                ['title' => 'Sales'],
                ['title' => 'Orders'],
            ],
            'columns' => $columns,
            'server_side' => true,
            'action_button' => '',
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
                    <a href="' . route('admin.orders.show', $order->id) . '" class="inline-flex items-center gap-1 rounded-md bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100"><i class="fas fa-eye"></i><span>View</span></a>
                    <a href="' . route('admin.orders.edit', $order->id) . '" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Edit</span></a>
                    <button type="button" onclick="deleteOrder(' . $order->id . ')" class="inline-flex items-center gap-1 rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100"><i class="fas fa-trash"></i><span>Delete</span></button>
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
        $users = User::query()
            ->where('can_access_admin_panel', false)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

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
            $order = Order::create($validated);
            $this->createStatusHistory($order, null, $order->status, 'Order created');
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
        $order = $this->loadOrderRelations($order);
        $summary = $this->buildSummary($order);

        return view('admin.orders.show', compact('order', 'summary'));
    }

    /**
     * Show the form for editing the specified order.
     */
    public function edit(Order $order)
    {
        $users = User::query()
            ->where('can_access_admin_panel', false)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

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
            $previousStatus = $order->status;
            $order->update($validated);
            if ($previousStatus !== $order->status) {
                $this->createStatusHistory($order, $previousStatus, $order->status, 'Status updated from order edit');
            }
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
     * Generate invoice PDF.
     */
    public function invoice_pdf(Order $order)
    {
        $order = $this->loadOrderRelations($order);
        $summary = $this->buildSummary($order);

        $pdf = Pdf::loadView('admin.orders.pdf.invoice', compact('order', 'summary'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("invoice-{$order->order_number}.pdf");
    }

    /**
     * Generate payment slip PDF.
     */
    public function payment_slip_pdf(Order $order)
    {
        $order = $this->loadOrderRelations($order);
        $summary = $this->buildSummary($order);

        $pdf = Pdf::loadView('admin.orders.pdf.payment-slip', compact('order', 'summary'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("payment-slip-{$order->order_number}.pdf");
    }

    /**
     * Update order status via AJAX
     */
    public function update_status(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
            'status_note' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $previousStatus = $order->status;
            $order->update(['status' => $validated['status']]);
            if ($previousStatus !== $order->status) {
                $this->createStatusHistory(
                    $order,
                    $previousStatus,
                    $order->status,
                    $validated['status_note'] ?? null
                );
            }

            return back()
                ->with('success', 'Order status updated successfully');
        } catch (Exception $e) {
            return back()
                ->with('error', 'Failed to update order status: ' . $e->getMessage());
        }
    }

    /**
     * Update order payment status and payment reference.
     */
    public function update_payment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:pending,paid,failed,refunded'],
            'payment_reference' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $previousPaymentStatus = $order->payment_status;
            $order->update([
                'payment_status' => $validated['payment_status'],
                'payment_reference' => $validated['payment_reference'] ?? null,
            ]);

            if ($previousPaymentStatus !== $order->payment_status) {
                // $this->createStatusHistory(
                //     $order,
                //     $order->status,
                //     $order->status,
                //     'Payment status changed to ' . $order->payment_status . ($order->payment_reference ? ' (Ref: ' . $order->payment_reference . ')' : '')
                // );
            }

            return back()->with('success', 'Payment status updated successfully');
        } catch (Exception $e) {
            return back()->with('error', 'Failed to update payment status: ' . $e->getMessage());
        }
    }

    private function loadOrderRelations(Order $order): Order
    {
        $order->load([
            'user',
            'customerAddress',
            'items.product.seller',
            'statusHistories.changedByUser',
        ]);

        return $order;
    }

    private function createStatusHistory(Order $order, ?string $previousStatus, string $newStatus, ?string $note = null): void
    {
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'changed_by' => auth()->id(),
            'note' => $note,
        ]);
    }

    private function buildSummary(Order $order): array
    {
        $subTotal = (float) ($order->sub_total ?? $order->items->sum('line_total'));
        $manualDiscount = (float) ($order->manual_discount_amount ?? 0);
        $promoDiscount = (float) ($order->promo_discount_amount ?? 0);
        $taxAmount = (float) ($order->tax_amount ?? 0);
        $shipping = 0.0;
        $grandTotal = (float) ($order->total_amount ?? 0);

        $paidAmount = (($order->payment_status ?? null) === 'paid' || in_array($order->status, ['delivered'], true))
            ? $grandTotal
            : 0.0;
        $dueAmount = max($grandTotal - $paidAmount, 0);
        $discountTotal = $manualDiscount + $promoDiscount;

        $vatGstBase = max($subTotal - $discountTotal, 0);
        $vatAmount = round($vatGstBase * 0.40 * 0.05, 2);
        $gstAmount = max(round($taxAmount - $vatAmount, 2), 0);

        return [
            'sub_total' => $subTotal,
            'manual_discount' => $manualDiscount,
            'promo_discount' => $promoDiscount,
            'discount_total' => $discountTotal,
            'shipping' => $shipping,
            'vat_amount' => $vatAmount,
            'gst_amount' => $gstAmount,
            'tax' => $taxAmount,
            'grand_total' => $grandTotal,
            'paid_amount' => $paidAmount,
            'due_amount' => $dueAmount,
        ];
    }
}

