<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RefundManagementController extends Controller
{
    use InteractsWithModuleSettings;

    public function index(Request $request)
    {
        $orders = collect($this->getSettingArray('module_refund_orders', []))->values();

        if ($request->ajax()) {
            return DataTables::of($orders)
                ->addColumn('action', fn () => '<span class="text-slate-400">No action</span>')
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.refunds.index', [
            'title' => 'Refund Requests',
            'page_title' => 'Refund Management',
            'table_id' => 'refunds-table',
            'url' => route('admin.refunds.index'),
            'breadcrumb' => [
                ['title' => 'Order Management'],
                ['title' => 'Refund Management'],
            ],
            'columns' => [
                ['data' => 'id', 'name' => 'id', 'th' => 'Order ID'],
                ['data' => 'return_date', 'name' => 'return_date', 'th' => 'Return Date'],
                ['data' => 'customer', 'name' => 'customer', 'th' => 'Customer'],
                ['data' => 'shop', 'name' => 'shop', 'th' => 'Shop'],
                ['data' => 'amount', 'name' => 'amount', 'th' => 'Amount'],
                ['data' => 'status', 'name' => 'status', 'th' => 'Status'],
                ['data' => 'payment_status', 'name' => 'payment_status', 'th' => 'Payment Status'],
                ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false],
            ],
        ]);
    }
}

