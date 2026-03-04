<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BannerSetup;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BannerSetupsController extends Controller
{
    public function __construct(private readonly FileUploadService $fileUploadService) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data($request);
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'image', 'name' => 'image', 'th' => 'Banner', 'orderable' => false, 'searchable' => false],
            ['data' => 'title', 'name' => 'title', 'th' => 'Title'],
            ['data' => 'own_shop', 'name' => 'is_for_own_shop', 'th' => 'Own Shop', 'orderable' => false, 'searchable' => false],
            ['data' => 'status', 'name' => 'is_active', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Created'],
            ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.promotion_management.banner_setups.index', [
            'title' => 'Banner Setup',
            'page_title' => 'Promotion Management',
            'breadcrumb' => [
                ['title' => 'Promotion Management'],
                ['title' => 'Banner Setup'],
            ],
            'columns' => $columns,
            'url' => route('admin.promotion_management.banner_setups.get_data'),
            'table_id' => 'banner_setups_table',
            'server_side' => true,
            'order' => [[0, 'desc']],
            'action_button' => '<a href="' . route('admin.promotion_management.banner_setups.create') . '" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-image"></i><span>Add New Banner</span></a>',
        ]);
    }

    public function get_data(Request $request)
    {
        $query = BannerSetup::query()->latest();

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('image', function (BannerSetup $banner) {
                return '<img src="' . e($banner->image_url) . '" alt="Banner image" class="h-12 w-28 rounded-md border border-slate-200 object-cover">';
            })
            ->addColumn('own_shop', fn (BannerSetup $banner) => $banner->is_for_own_shop ? 'Yes' : 'No')
            ->addColumn('status', function (BannerSetup $banner) {
                return $banner->is_active
                    ? '<span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>'
                    : '<span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>';
            })
            ->addColumn('created_at', fn (BannerSetup $banner) => $banner->created_at?->format('M d, Y'))
            ->addColumn('action', function (BannerSetup $banner) {
                return '<div class="flex items-center gap-2">
                    <a href="' . route('admin.promotion_management.banner_setups.edit', $banner) . '" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Edit</span></a>
                    <form action="' . route('admin.promotion_management.banner_setups.destroy', $banner) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this banner?\')">
                        <input type="hidden" name="_token" value="' . csrf_token() . '">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="inline-flex items-center gap-1 rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100"><i class="fas fa-trash"></i><span>Delete</span></button>
                    </form>
                </div>';
            })
            ->filter(function ($query) use ($request) {
                $search = trim((string) data_get($request->input('search'), 'value'));
                if ($search === '') {
                    return;
                }

                $query->where('title', 'like', "%{$search}%");
            })
            ->rawColumns(['image', 'status', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.promotion_management.banner_setups.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'banner_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $image = $this->fileUploadService->uploadImage($request->file('banner_file'), 'promotions/banners');

        BannerSetup::create([
            'title' => $validated['title'],
            'image' => $image,
            'is_for_own_shop' => $request->boolean('is_for_own_shop'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.promotion_management.banner_setups.index')
            ->with('success', 'Banner created successfully.');
    }

    public function edit(BannerSetup $banner_setup)
    {
        return view('admin.promotion_management.banner_setups.edit', compact('banner_setup'));
    }

    public function update(Request $request, BannerSetup $banner_setup)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'banner_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $payload = [
            'title' => $validated['title'],
            'is_for_own_shop' => $request->boolean('is_for_own_shop'),
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('banner_file')) {
            $this->fileUploadService->delete($banner_setup->image);
            $payload['image'] = $this->fileUploadService->uploadImage($request->file('banner_file'), 'promotions/banners');
        }

        $banner_setup->update($payload);

        return redirect()
            ->route('admin.promotion_management.banner_setups.index')
            ->with('success', 'Banner updated successfully.');
    }

    public function destroy(BannerSetup $banner_setup)
    {
        $this->fileUploadService->delete($banner_setup->image);
        $banner_setup->delete();

        return redirect()
            ->route('admin.promotion_management.banner_setups.index')
            ->with('success', 'Banner deleted successfully.');
    }
}
