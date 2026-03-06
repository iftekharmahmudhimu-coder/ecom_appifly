<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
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
            ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false, 'searchable' => false],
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
            'action_button' => '<a href="' . route('admin.customers.create') . '" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-user-plus"></i><span>Add Customer</span></a>',
        ]);
    }

    /**
     * Get customers data for DataTable.
     */
    public function get_data(Request $request)
    {
        $customers = User::query()
            ->whereHas('roles', fn($q) => $q->where('name', 'customer'))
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
            ->addColumn('action', function ($customer) {
                return '<div class="flex items-center gap-2">'
                    . '<a href="' . route('admin.customers.edit', $customer) . '" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Edit</span></a>'
                    . '</div>';
            })
            ->rawColumns(['name', 'status', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:60', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'is_active' => ['nullable', 'boolean'],
            'addresses' => ['nullable', 'array'],
            'addresses.*.type' => ['required_with:addresses', 'in:home,office'],
            'addresses.*.address' => ['required_with:addresses', 'string'],
            'addresses.*.area' => ['nullable', 'string', 'max:255'],
            'addresses.*.post_code' => ['nullable', 'string', 'max:40'],
        ]);

        try {
            $userId = strtoupper(Str::random(8));
            while (User::query()->where('userid', $userId)->exists()) {
                $userId = strtoupper(Str::random(8));
            }

            $customer = User::create([
                'name' => $validated['name'],
                'userid' => $validated['phone'] ?? $userId,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'is_active' => (bool) ($validated['is_active'] ?? true),
                'can_access_admin_panel' => false,
                'password' => bcrypt(env('DEFAULT_PASSWORD', 'welcome@123')),
            ]);

            Role::findOrCreate('customer', 'web');
            $customer->syncRoles(['customer']);

            $this->syncAddresses($customer, $validated['addresses'] ?? []);

            return redirect()->route('admin.customers.index')
                ->with('success', 'Customer created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to create customer: ' . $e->getMessage());
        }
    }

    public function edit(User $customer)
    {
        if ($customer->can_access_admin_panel) {
            abort(404);
        }

        $customer->load('addresses');

        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        if ($customer->can_access_admin_panel) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:60', 'unique:users,phone,' . $customer->id],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $customer->id],
            'is_active' => ['nullable', 'boolean'],
            'addresses' => ['nullable', 'array'],
            'addresses.*.type' => ['required_with:addresses', 'in:home,office'],
            'addresses.*.address' => ['required_with:addresses', 'string'],
            'addresses.*.area' => ['nullable', 'string', 'max:255'],
            'addresses.*.post_code' => ['nullable', 'string', 'max:40'],
        ]);

        try {
            $customer->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'customer_type' => 'user',
                'is_active' => (bool) ($validated['is_active'] ?? false),
            ]);
            Role::findOrCreate('customer', 'web');
            $customer->syncRoles(['customer']);

            $this->syncAddresses($customer, $validated['addresses'] ?? []);

            return redirect()->route('admin.customers.index')
                ->with('success', 'Customer updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update customer: ' . $e->getMessage());
        }
    }

    private function syncAddresses(User $customer, array $addresses): void
    {
        $prepared = collect($addresses)
            ->filter(fn($row) => filled($row['address'] ?? null))
            ->map(fn($row) => [
                'type' => $row['type'],
                'address' => $row['address'],
                'area' => $row['area'] ?? null,
                'post_code' => $row['post_code'] ?? null,
            ])
            ->values();

        $customer->addresses()->delete();

        if ($prepared->isNotEmpty()) {
            $customer->addresses()->createMany($prepared->all());
        }
    }
}

