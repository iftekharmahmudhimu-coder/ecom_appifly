<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CustomersController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data($request);
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
            ['data' => 'userid', 'name' => 'userid', 'th' => 'User ID'],
            ['data' => 'phone', 'name' => 'phone', 'th' => 'Phone'],
            ['data' => 'email', 'name' => 'email', 'th' => 'Email'],
            ['data' => 'status', 'name' => 'is_active', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Joined'],
        ];

        return view('admin.customers.index', [
            'title' => 'Customers',
            'page_title' => 'Customers Management',
            'breadcrumb' => [
                ['title' => 'User Management'],
                ['title' => 'Customers'],
            ],
            'columns' => $columns,
            'url' => route('admin.customers.get_data'),
            'table_id' => 'customers_table',
            'server_side' => true,
            'order' => [[6, 'desc']],
        ]);
    }

    /**
     * Get customers data for DataTable.
     */
    public function get_data(Request $request)
    {
        $customers = User::query()
            ->where('can_access_admin_panel', false)
            ->latest();

        return DataTables::of($customers)
            ->addIndexColumn()
            ->addColumn('name', function ($customer) {
                return '<div class="flex items-center gap-3">'
                    . '<img src="https://ui-avatars.com/api/?name=' . urlencode($customer->name) . '" alt="' . e($customer->name) . '" class="w-8 h-8 rounded-full">'
                    . '<span class="text-sm font-medium text-gray-900">' . e($customer->name) . '</span>'
                    . '</div>';
            })
            ->addColumn('userid', fn($customer) => e($customer->userid))
            ->addColumn('phone', fn($customer) => e($customer->phone ?? '-'))
            ->addColumn('email', fn($customer) => e($customer->email ?? '-'))
            ->addColumn('status', function ($customer) {
                $status = $customer->is_active ? 'Active' : 'Inactive';
                $color = $customer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                return '<span class="px-3 py-1 rounded-full text-xs font-medium ' . $color . '">' . $status . '</span>';
            })
            ->addColumn('created_at', function ($customer) {
                return $customer->created_at?->format('M d, Y') ?? '-';
            })
            ->rawColumns(['name', 'status'])
            ->make(true);
    }
}
