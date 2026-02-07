<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SellersController extends Controller
{
    /**
     * Display a listing of the sellers.
     */
    public function index()
    {
        if (request()->ajax()) {
            return $this->get_data(request());
        }

        $columns = [
            ['data' => 'user_name', 'name' => 'user_name', 'th' => 'User'],
            ['data' => 'shop_name', 'name' => 'shop_name', 'th' => 'Shop Name'],
            ['data' => 'status', 'name' => 'status', 'th' => 'Status'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'th' => 'Action'],
        ];

        return view('admin.sellers.index', [
            'columns' => $columns,
            'url' => route('admin.sellers.index'),
            'table_id' => 'sellers_table',
            'server_side' => true,
        ]);
    }

    /**
     * Get sellers data for DataTables
     */
    public function get_data(Request $request)
    {
        if ($request->ajax()) {
            $sellers = Seller::with('user')->select('sellers.*');

            return DataTables::of($sellers)
                ->addColumn('action', function ($seller) {
                    return '
                        <a href="' . route('admin.sellers.show', $seller) . '" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="' . route('admin.sellers.edit', $seller) . '" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="' . $seller->id . '">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    ';
                })
                ->addColumn('status', function ($seller) {
                    $badge = $seller->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                    $verified = $seller->is_verified ? '<span class="badge bg-info">Verified</span>' : '<span class="badge bg-warning">Unverified</span>';
                    return $badge . ' ' . $verified;
                })
                ->addColumn('user_name', function ($seller) {
                    return $seller->user?->name ?? 'N/A';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
    }

    /**
     * Show the form for creating a new seller.
     */
    public function create()
    {
        $users = User::doesntHave('seller')->get();
        return view('admin.sellers.create', compact('users'));
    }

    /**
     * Store a newly created seller in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:sellers',
            'shop_name' => 'required|string|max:255|unique:sellers',
            'shop_description' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'logo_url' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        Seller::create($validated);

        return redirect()->route('admin.sellers.index')->with('success', 'Seller created successfully.');
    }

    /**
     * Display the specified seller.
     */
    public function show(Seller $seller)
    {
        return view('admin.sellers.show', compact('seller'));
    }

    /**
     * Show the form for editing the specified seller.
     */
    public function edit(Seller $seller)
    {
        $users = User::where('id', $seller->user_id)->orWhereDoesntHave('seller')->get();
        return view('admin.sellers.edit', compact('seller', 'users'));
    }

    /**
     * Update the specified seller in storage.
     */
    public function update(Request $request, Seller $seller)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255|unique:sellers,shop_name,' . $seller->id,
            'shop_description' => 'nullable|string',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'logo_url' => 'nullable|string',
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $seller->update($validated);

        return redirect()->route('admin.sellers.index')->with('success', 'Seller updated successfully.');
    }

    /**
     * Remove the specified seller from storage.
     */
    public function destroy(Seller $seller)
    {
        $seller->delete();

        return response()->json(['message' => 'Seller deleted successfully.']);
    }
}
