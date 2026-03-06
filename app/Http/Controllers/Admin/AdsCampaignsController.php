<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdCampaign;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AdsCampaignsController extends Controller
{
    public function __construct(private readonly FileUploadService $fileUploadService) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data($request);
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'image', 'name' => 'image', 'th' => 'Ad Image', 'orderable' => false, 'searchable' => false],
            ['data' => 'title', 'name' => 'title', 'th' => 'Title'],
            ['data' => 'status', 'name' => 'is_active', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
            ['data' => 'created_at', 'name' => 'created_at', 'th' => 'Created'],
            ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.promotion_management.ads_campaigns.index', [
            'title' => 'Ads Campaign',
            'page_title' => 'Promotion Management',
            'breadcrumb' => [
                ['title' => 'Promotion Management'],
                ['title' => 'Ads Campaign'],
            ],
            'columns' => $columns,
            'url' => route('admin.promotion_management.ads_campaigns.get_data'),
            'table_id' => 'ads_campaigns_table',
            'server_side' => true,
            'order' => [[0, 'desc']],
            'action_button' => '<a href="' . route('admin.promotion_management.ads_campaigns.create') . '" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-bullhorn"></i><span>Add New Ad</span></a>',
        ]);
    }

    public function get_data(Request $request)
    {
        $query = AdCampaign::query()->latest();

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('image', function (AdCampaign $ad) {
                return '<img src="' . e($ad->image_url) . '" alt="Ad image" class="h-12 w-20 rounded-md border border-slate-200 object-cover">';
            })
            ->addColumn('status', function (AdCampaign $ad) {
                return $ad->is_active
                    ? '<span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>'
                    : '<span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>';
            })
            ->addColumn('created_at', fn (AdCampaign $ad) => $ad->created_at?->format('M d, Y'))
            ->addColumn('action', function (AdCampaign $ad) {
                return '<div class="flex items-center gap-2">
                    <a href="' . route('admin.promotion_management.ads_campaigns.edit', $ad) . '" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Edit</span></a>
                    <form action="' . route('admin.promotion_management.ads_campaigns.destroy', $ad) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this ad?\')">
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
        return view('admin.promotion_management.ads_campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'ad_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $image = $this->fileUploadService->uploadImage($request->file('ad_file'), 'promotions/ads');

        AdCampaign::create([
            'title' => $validated['title'],
            'image' => $image,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.promotion_management.ads_campaigns.index')
            ->with('success', 'Ad campaign created successfully.');
    }

    public function edit(AdCampaign $ads_campaign)
    {
        return view('admin.promotion_management.ads_campaigns.edit', [
            'ads_campaign' => $ads_campaign,
        ]);
    }

    public function update(Request $request, AdCampaign $ads_campaign)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'ad_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $payload = [
            'title' => $validated['title'],
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('ad_file')) {
            $this->fileUploadService->delete($ads_campaign->image);
            $payload['image'] = $this->fileUploadService->uploadImage($request->file('ad_file'), 'promotions/ads');
        }

        $ads_campaign->update($payload);

        return redirect()
            ->route('admin.promotion_management.ads_campaigns.index')
            ->with('success', 'Ad campaign updated successfully.');
    }

    public function destroy(AdCampaign $ads_campaign)
    {
        $this->fileUploadService->delete($ads_campaign->image);
        $ads_campaign->delete();

        return redirect()
            ->route('admin.promotion_management.ads_campaigns.index')
            ->with('success', 'Ad campaign deleted successfully.');
    }
}
