<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class WithdrawsController extends Controller
{
    use InteractsWithModuleSettings;

    public function index(Request $request)
    {
        $withdraws = collect($this->getSettingArray('module_withdraw_requests', []))->values();

        if ($request->ajax()) {
            return DataTables::of($withdraws)
                ->addColumn('sl', fn ($row) => $row['id'] ?? '-')
                ->addColumn('action', function ($row) {
                    return '<button type="button" onclick="openWithdrawStatusModal(' . (int) ($row['id'] ?? 0) . ')" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Update</span></button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.withdraws.index', [
            'title' => 'Withdraw Requests',
            'page_title' => 'Withdraws',
            'table_id' => 'withdraws-table',
            'url' => route('admin.withdraws.index'),
            'shopInfo' => $this->getSettingArray('module_withdraw_shop', ['shop_name' => 'Easy Life', 'owner_name' => 'ramu', 'email' => 'shop@readyecommerce.com', 'phone' => '01100088800']),
            'columns' => [
                ['data' => 'id', 'name' => 'id', 'th' => 'SL'],
                ['data' => 'amount', 'name' => 'amount', 'th' => 'Amount'],
                ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
                ['data' => 'contact', 'name' => 'contact', 'th' => 'Contact'],
                ['data' => 'status', 'name' => 'status', 'th' => 'Status'],
                ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false],
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'name' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $withdraws = $this->getSettingArray('module_withdraw_requests', []);
        $validated['id'] = (int) collect($withdraws)->max('id') + 1;
        $validated['status'] = 'pending';
        $validated['requested_at'] = now()->format('Y-m-d H:i:s');
        $withdraws[] = $validated;

        $this->putSettingArray('module_withdraw_requests', $withdraws, 'Withdraw requests');

        return back()->with('success', 'Withdraw request added successfully.');
    }

    public function updateStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
            'status' => ['required', 'in:pending,approved,rejected'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $withdraws = collect($this->getSettingArray('module_withdraw_requests', []))
            ->map(function (array $row) use ($validated) {
                if ((int) ($row['id'] ?? 0) === (int) $validated['id']) {
                    $row['status'] = $validated['status'];
                    $row['reason'] = $validated['reason'] ?? null;
                }

                return $row;
            })
            ->values()
            ->all();

        $this->putSettingArray('module_withdraw_requests', $withdraws, 'Withdraw requests');

        return back()->with('success', 'Withdraw status updated.');
    }
}

