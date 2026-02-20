<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class SellersController extends Controller
{
    public function __construct(private readonly FileUploadService $fileUploadService) {}

    /**
     * Display a listing of the sellers.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data($request);
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'user_name', 'name' => 'user_name', 'th' => 'User', 'orderable' => false, 'searchable' => false],
            ['data' => 'shop_name', 'name' => 'shop_name', 'th' => 'Shop Name'],
            ['data' => 'status', 'name' => 'status', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Created'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'th' => 'Action'],
        ];

        return view('admin.sellers.index', [
            'title' => 'Sellers',
            'page_title' => 'Sellers Management',
            'breadcrumb' => [
                ['title' => 'Users'],
                ['title' => 'Sellers'],
            ],
            'columns' => $columns,
            'url' => route('admin.sellers.get_data'),
            'table_id' => 'sellers_table',
            'server_side' => true,
            'action_button' => '<a href="' . route('admin.sellers.create') . '" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium">Add Seller</a>',
        ]);
    }

    /**
     * Get sellers data for DataTables
     */
    public function get_data(Request $request)
    {
        $sellers = Seller::with('user')->select('sellers.*')->latest();

        return DataTables::of($sellers)
            ->addIndexColumn()
            ->addColumn('action', function ($seller) {
                return '<div class="flex items-center gap-2">
                    <a href="' . route('admin.sellers.show', $seller) . '" class="inline-flex items-center rounded-md bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100">View</a>
                    <a href="' . route('admin.sellers.edit', $seller) . '" class="inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Edit</a>
                    <form action="' . route('admin.sellers.destroy', $seller) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this seller?\')">
                        <input type="hidden" name="_token" value="' . csrf_token() . '">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="inline-flex items-center rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100">Delete</button>
                    </form>
                </div>';
            })
            ->addColumn('status', function ($seller) {
                $active = $seller->is_active
                    ? '<span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>'
                    : '<span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>';
                $verified = $seller->is_verified
                    ? '<span class="px-2 py-1 rounded-full text-xs font-medium bg-sky-100 text-sky-800">Verified</span>'
                    : '<span class="px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Unverified</span>';
                return $active . ' ' . $verified;
            })
            ->addColumn('user_name', function ($seller) {
                return $seller->user?->name ?? 'N/A';
            })
            ->addColumn('created_at', function ($seller) {
                return $seller->created_at?->format('M d, Y');
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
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
            'banner_url' => 'nullable|string',
            'logo_file' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'banner_file' => 'required|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        try {
            if ($request->hasFile('logo_file')) {
                $validated['logo_url'] = $this->fileUploadService->uploadImage($request->file('logo_file'), 'sellers/logos');
            }

            if ($request->hasFile('banner_file')) {
                $validated['banner_url'] = $this->fileUploadService->uploadImage($request->file('banner_file'), 'sellers/banners');
            }

            $validated['is_verified'] = $request->boolean('is_verified');
            $validated['is_active'] = $request->boolean('is_active');

            Seller::create($validated);

            return redirect()->route('admin.sellers.index')->with('success', 'Seller created successfully.');
        } catch (Throwable $th) {
            return back()->withInput()->with('error', 'An error occurred while creating the seller: ' . $th->getMessage());
        }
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
            'banner_url' => 'nullable|string',
            'logo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'banner_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);

        try {
            if ($request->hasFile('logo_file')) {
                $this->fileUploadService->delete($seller->getRawOriginal('logo_url'));
                $validated['logo_url'] = $this->fileUploadService->uploadImage($request->file('logo_file'), 'sellers/logos');
            }

            if ($request->hasFile('banner_file')) {
                $this->fileUploadService->delete($seller->getRawOriginal('banner_url'));
                $validated['banner_url'] = $this->fileUploadService->uploadImage($request->file('banner_file'), 'sellers/banners');
            }

            $validated['is_verified'] = $request->boolean('is_verified');
            $validated['is_active'] = $request->boolean('is_active');

            $seller->update($validated);

            return redirect()->route('admin.sellers.index')->with('success', 'Seller updated successfully.');
        } catch (Throwable $th) {
            return back()->withInput()->with('error', 'An error occurred while updating the seller: ' . $th->getMessage());
        }
    }

    /**
     * Remove the specified seller from storage.
     */
    public function destroy(Seller $seller)
    {
        $this->fileUploadService->delete($seller->getRawOriginal('logo_url'));
        $this->fileUploadService->delete($seller->getRawOriginal('banner_url'));
        $seller->delete();

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Seller deleted successfully.']);
        }

        return redirect()->route('admin.sellers.index')->with('success', 'Seller deleted successfully.');
    }
}
