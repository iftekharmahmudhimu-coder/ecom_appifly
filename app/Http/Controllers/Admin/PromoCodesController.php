<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use App\Models\Seller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class PromoCodesController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return $this->get_data($request);
        }

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'th' => '#', 'orderable' => false, 'searchable' => false],
            ['data' => 'code', 'name' => 'code', 'th' => 'Coupon Code'],
            ['data' => 'discount_type', 'name' => 'discount_type', 'th' => 'Type'],
            ['data' => 'discount_value', 'name' => 'discount_value', 'th' => 'Discount'],
            ['data' => 'validity', 'name' => 'starts_at', 'th' => 'Validity', 'orderable' => false, 'searchable' => false],
            ['data' => 'status', 'name' => 'is_active', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
            ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.promotion_management.promo_codes.index', [
            'title' => 'Promo Codes',
            'page_title' => 'Promotion Management',
            'breadcrumb' => [
                ['title' => 'Promotion Management'],
                ['title' => 'Promo Codes'],
            ],
            'columns' => $columns,
            'url' => route('admin.promotion_management.promo_codes.get_data'),
            'table_id' => 'promo_codes_table',
            'server_side' => true,
            'order' => [[0, 'desc']],
            'action_button' => '<a href="' . route('admin.promotion_management.promo_codes.create') . '" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-ticket-alt"></i><span>Add New Promo</span></a>',
        ]);
    }

    public function get_data(Request $request)
    {
        $query = PromoCode::query()->latest();

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('discount_type', fn(PromoCode $promo) => ucfirst($promo->discount_type))
            ->addColumn('discount_value', function (PromoCode $promo) {
                return $promo->discount_type === PromoCode::TYPE_PERCENTAGE
                    ? number_format((float) $promo->discount_value, 2) . '%'
                    : '$' . number_format((float) $promo->discount_value, 2);
            })
            ->addColumn('validity', function (PromoCode $promo) {
                return $promo->starts_at?->format('M d, Y H:i') . ' - ' . $promo->ends_at?->format('M d, Y H:i');
            })
            ->addColumn('status', function (PromoCode $promo) {
                return $promo->is_active
                    ? '<span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>'
                    : '<span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Inactive</span>';
            })
            ->addColumn('action', function (PromoCode $promo) {
                return '<div class="flex items-center gap-2">
                    <a href="' . route('admin.promotion_management.promo_codes.show', $promo) . '" class="inline-flex items-center gap-1 rounded-md bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100"><i class="fas fa-eye"></i><span>View</span></a>
                    <a href="' . route('admin.promotion_management.promo_codes.edit', $promo) . '" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Edit</span></a>
                    <form action="' . route('admin.promotion_management.promo_codes.destroy', $promo) . '" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this promo code?\')">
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

                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('discount_type', 'like', "%{$search}%")
                        ->orWhere('discount_value', 'like', "%{$search}%")
                        ->orWhere('min_order_amount', 'like', "%{$search}%");
                });
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.promotion_management.promo_codes.create', [
            'sellers' => Seller::query()->orderBy('shop_name')->get(['id', 'shop_name']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);
        $promo = PromoCode::create($validated + ['created_by' => auth()->id()]);
        $promo->sellers()->sync($request->input('seller_ids', []));

        return redirect()
            ->route('admin.promotion_management.promo_codes.index')
            ->with('success', 'Promo code created successfully.');
    }

    public function show(PromoCode $promo_code)
    {
        $promo_code->load('sellers:id,shop_name');

        return view('admin.promotion_management.promo_codes.show', compact('promo_code'));
    }

    public function edit(PromoCode $promo_code)
    {
        return view('admin.promotion_management.promo_codes.edit', [
            'promo_code' => $promo_code->load('sellers:id,shop_name'),
            'sellers' => Seller::query()->orderBy('shop_name')->get(['id', 'shop_name']),
        ]);
    }

    public function update(Request $request, PromoCode $promo_code)
    {
        $validated = $this->validated($request, $promo_code->id);
        $promo_code->update($validated);
        $promo_code->sellers()->sync($request->input('seller_ids', []));

        return redirect()
            ->route('admin.promotion_management.promo_codes.index')
            ->with('success', 'Promo code updated successfully.');
    }

    public function destroy(PromoCode $promo_code)
    {
        $promo_code->delete();

        return redirect()
            ->route('admin.promotion_management.promo_codes.index')
            ->with('success', 'Promo code deleted successfully.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100', 'unique:promo_codes,code' . ($ignoreId ? ',' . $ignoreId . ',id' : '')],
            'discount_type' => ['required', 'in:amount,percentage'],
            'discount_value' => ['required', 'numeric', 'min:0.01'],
            'min_order_amount' => ['required', 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:0'],
            'per_user_limit' => ['nullable', 'integer', 'min:1'],
            'start_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'end_time' => ['required', 'date_format:H:i'],
            'seller_ids' => ['nullable', 'array'],
            'seller_ids.*' => ['integer', 'exists:sellers,id'],
        ]);

        if ($validated['discount_type'] === PromoCode::TYPE_PERCENTAGE && (float) $validated['discount_value'] > 100) {
            throw ValidationException::withMessages([
                'discount_value' => ['Percentage discount cannot be greater than 100.'],
            ]);
        }

        $startsAt = Carbon::parse($validated['start_date'] . ' ' . $validated['start_time']);
        $endsAt = Carbon::parse($validated['end_date'] . ' ' . $validated['end_time']);

        if ($endsAt->lessThanOrEqualTo($startsAt)) {
            throw ValidationException::withMessages([
                'end_time' => ['Expired date/time must be after start date/time.'],
            ]);
        }

        return [
            'code' => strtoupper(trim($validated['code'])),
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'min_order_amount' => $validated['min_order_amount'],
            'max_discount_amount' => $validated['max_discount_amount'] ?? null,
            'per_user_limit' => $validated['per_user_limit'] ?? null,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'is_active' => $request->boolean('is_active', true),
        ];
    }
}

