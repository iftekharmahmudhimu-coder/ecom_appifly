<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashDeal;
use App\Services\FileUploadService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class FlashDealsController extends Controller
{
    public function __construct(private readonly FileUploadService $fileUploadService) {}

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data($request);
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'thumbnail', 'name' => 'thumbnail', 'th' => 'Thumbnail', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
            ['data' => 'minimum_discount', 'name' => 'minimum_discount', 'th' => 'Minimum Discount'],
            ['data' => 'starts_at', 'name' => 'starts_at', 'th' => 'Start'],
            ['data' => 'ends_at', 'name' => 'ends_at', 'th' => 'End'],
            ['data' => 'status', 'name' => 'is_active', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
            ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.promotion_management.flash_deals.index', [
            'title' => 'Flash Deals',
            'page_title' => 'Promotion Management',
            'breadcrumb' => [
                ['title' => 'Promotion Management'],
                ['title' => 'Flash Deals'],
            ],
            'columns' => $columns,
            'url' => route('admin.promotion_management.flash_deals.get_data'),
            'table_id' => 'flash_deals_table',
            'server_side' => true,
            'order' => [[0, 'desc']],
            'action_button' => '<a href="' . route('admin.promotion_management.flash_deals.create') . '" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-bolt"></i><span>Add Flash Deal</span></a>',
        ]);
    }

    public function get_data(Request $request)
    {
        $query = FlashDeal::query()->latest();

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('thumbnail', function (FlashDeal $deal) {
                return '<img src="' . e($deal->thumbnail_url) . '" alt="Flash deal thumbnail" class="h-12 w-20 rounded-md border border-slate-200 object-cover">';
            })
            ->addColumn('minimum_discount', fn (FlashDeal $deal) => number_format((float) $deal->minimum_discount, 2))
            ->addColumn('starts_at', fn (FlashDeal $deal) => $deal->starts_at?->format('M d, Y H:i'))
            ->addColumn('ends_at', fn (FlashDeal $deal) => $deal->ends_at?->format('M d, Y H:i'))
            ->addColumn('status', function (FlashDeal $deal) {
                return $deal->is_active
                    ? '<span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>'
                    : '<span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>';
            })
            ->addColumn('action', function (FlashDeal $deal) {
                return '<div class="flex items-center gap-2">
                    <a href="' . route('admin.promotion_management.flash_deals.edit', $deal) . '" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Edit</span></a>
                    <form action="' . route('admin.promotion_management.flash_deals.destroy', $deal) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this flash deal?\')">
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

                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->rawColumns(['thumbnail', 'status', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.promotion_management.flash_deals.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        if ($request->hasFile('thumbnail_file')) {
            $validated['thumbnail'] = $this->fileUploadService->uploadImage($request->file('thumbnail_file'), 'promotions/flash_deals');
        }

        FlashDeal::create($validated);

        return redirect()
            ->route('admin.promotion_management.flash_deals.index')
            ->with('success', 'Flash deal created successfully.');
    }

    public function edit(FlashDeal $flash_deal)
    {
        return view('admin.promotion_management.flash_deals.edit', compact('flash_deal'));
    }

    public function update(Request $request, FlashDeal $flash_deal)
    {
        $validated = $this->validated($request);

        if ($request->hasFile('thumbnail_file')) {
            $this->fileUploadService->delete($flash_deal->thumbnail);
            $validated['thumbnail'] = $this->fileUploadService->uploadImage($request->file('thumbnail_file'), 'promotions/flash_deals');
        }

        $flash_deal->update($validated);

        return redirect()
            ->route('admin.promotion_management.flash_deals.index')
            ->with('success', 'Flash deal updated successfully.');
    }

    public function destroy(FlashDeal $flash_deal)
    {
        $this->fileUploadService->delete($flash_deal->thumbnail);
        $flash_deal->delete();

        return redirect()
            ->route('admin.promotion_management.flash_deals.index')
            ->with('success', 'Flash deal deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'minimum_discount' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'end_time' => ['required', 'date_format:H:i'],
            'description' => ['required', 'string'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $startsAt = Carbon::parse($validated['start_date'] . ' ' . $validated['start_time']);
        $endsAt = Carbon::parse($validated['end_date'] . ' ' . $validated['end_time']);

        if ($endsAt->lessThanOrEqualTo($startsAt)) {
            throw ValidationException::withMessages([
                'end_time' => ['End date/time must be after start date/time.'],
            ]);
        }

        return [
            'name' => $validated['name'],
            'minimum_discount' => $validated['minimum_discount'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'description' => $validated['description'],
            'is_active' => $request->boolean('is_active', true),
        ];
    }
}
