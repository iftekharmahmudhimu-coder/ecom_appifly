<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WithdrawRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class WithdrawsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $canApprove = $this->canApprove($user);
        $seller = $user?->seller;

        $query = WithdrawRequest::query()
            ->with('seller.user')
            ->latest('id');

        if (! $canApprove) {
            if (! $seller) {
                $query->whereRaw('1 = 0');
            } else {
                $query->where('seller_id', $seller->id);
            }
        }

        if ($request->ajax()) {
            return DataTables::eloquent($query)
                ->addColumn('status_badge', function (WithdrawRequest $row) {
                    $status = strtolower((string) $row->status);
                    $map = [
                        'approved' => 'bg-emerald-100 text-emerald-700',
                        'rejected' => 'bg-red-100 text-red-700',
                        'pending' => 'bg-amber-100 text-amber-700',
                    ];
                    $class = $map[$status] ?? 'bg-slate-100 text-slate-700';

                    return '<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ' . $class . '">' . e(ucfirst($status)) . '</span>';
                })
                ->addColumn('seller_name', function (WithdrawRequest $row) {
                    return $row->seller?->shop_name ?? $row->seller?->user?->name ?? '-';
                })
                ->addColumn('requested_at_display', fn (WithdrawRequest $row) => optional($row->requested_at)->format('Y-m-d H:i') ?? '-')
                ->addColumn('action', function (WithdrawRequest $row) use ($canApprove) {
                    if (! $canApprove) {
                        return '-';
                    }

                    return '<button type="button" onclick="openWithdrawStatusModal(' . (int) $row->id . ')" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Update</span></button>';
                })
                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }

        return view('admin.withdraws.index', [
            'title' => 'Withdraw Requests',
            'page_title' => 'Withdraws',
            'table_id' => 'withdraws-table',
            'url' => route('admin.withdraws.index'),
            'canApprove' => $canApprove,
            'canCreate' => (bool) $seller,
            'shopInfo' => [
                'shop_name' => $seller?->shop_name ?? '-',
                'owner_name' => $seller?->contact_person ?? $user?->name ?? '-',
                'email' => $seller?->email ?? $user?->email ?? '-',
                'phone' => $seller?->phone ?? $user?->phone ?? '-',
            ],
            'columns' => [
                ['data' => 'id', 'name' => 'id', 'th' => 'SL'],
                ['data' => 'amount', 'name' => 'amount', 'th' => 'Amount'],
                ['data' => 'seller_name', 'name' => 'seller_name', 'th' => 'Supplier', 'orderable' => false, 'searchable' => false],
                ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
                ['data' => 'contact', 'name' => 'contact', 'th' => 'Contact'],
                ['data' => 'status_badge', 'name' => 'status_badge', 'th' => 'Status', 'orderable' => false, 'searchable' => false],
                ['data' => 'requested_at_display', 'name' => 'requested_at', 'th' => 'Requested At'],
                ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false, 'searchable' => false],
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $seller = $user?->seller;
        if (! $seller) {
            return back()->with('error', 'Only supplier accounts can create withdraw requests.');
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'name' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['seller_id'] = $seller->id;
        $validated['status'] = 'pending';
        $validated['requested_at'] = now();
        WithdrawRequest::query()->create($validated);

        return back()->with('success', 'Withdraw request added successfully.');
    }

    public function updateStatus(Request $request): RedirectResponse
    {
        if (! $this->canApprove($request->user())) {
            abort(403, 'Only admin or superadmin can approve/reject withdraw requests.');
        }

        $validated = $request->validate([
            'id' => ['required', 'integer'],
            'status' => ['required', 'in:pending,approved,rejected'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $withdraw = WithdrawRequest::query()->findOrFail($validated['id']);
        $withdraw->update([
            'status' => $validated['status'],
            'reason' => $validated['reason'] ?? null,
        ]);

        return back()->with('success', 'Withdraw status updated.');
    }

    private function canApprove($user): bool
    {
        if (! $user) {
            return false;
        }

        return (bool) ($user->is_superadmin || $user->hasRole('admin'));
    }
}

