<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SubscriptionPlansController extends Controller
{
    use InteractsWithModuleSettings;

    public function index(Request $request)
    {
        $plans = collect($this->getSettingArray('module_subscription_plans', []))->values();

        if ($request->ajax()) {
            return DataTables::of($plans)
                ->addColumn('popular', fn ($row) => !empty($row['is_popular']) ? 'Yes' : 'No')
                ->addColumn('action', function ($row) {
                    return '<div class="flex items-center gap-2"><a href="' . route('admin.subscription_plans.create') . '" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"><i class="fas fa-pen"></i><span>Edit</span></a><form method="POST" action="' . route('admin.subscription_plans.delete', (int) ($row['id'] ?? 0)) . '" onsubmit="return confirm(\'Delete this plan?\')">' . csrf_field() . '<button type="submit" class="inline-flex items-center gap-1 rounded-md bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100"><i class="fas fa-trash"></i><span>Delete</span></button></form></div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.subscription_plans.index', [
            'title' => 'Subscription Plans',
            'page_title' => 'Subscription Plans',
            'table_id' => 'subscription-plans-table',
            'url' => route('admin.subscription_plans.index'),
            'columns' => [
                ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
                ['data' => 'price', 'name' => 'price', 'th' => 'Price'],
                ['data' => 'duration', 'name' => 'duration', 'th' => 'Duration (days)'],
                ['data' => 'sell_limit', 'name' => 'sell_limit', 'th' => 'Sell Limit'],
                ['data' => 'popular', 'name' => 'popular', 'th' => 'Popular'],
                ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false],
            ],
            'action_button' => '<a href="' . route('admin.subscription_plans.create') . '" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium"><i class="fas fa-plus-circle"></i><span>Add New Plan</span></a>',
        ]);
    }

    public function create()
    {
        return view('admin.subscription_plans.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'sell_limit' => ['nullable', 'integer', 'min:0'],
            'is_popular' => ['nullable', 'boolean'],
        ]);

        $plans = $this->getSettingArray('module_subscription_plans', []);
        $validated['id'] = (int) collect($plans)->max('id') + 1;
        $validated['is_popular'] = (bool) ($validated['is_popular'] ?? false);
        $plans[] = $validated;

        $this->putSettingArray('module_subscription_plans', $plans, 'Subscription plans');

        return redirect()->route('admin.subscription_plans.index')->with('success', 'Plan created successfully.');
    }

    public function delete(int $id): RedirectResponse
    {
        $plans = collect($this->getSettingArray('module_subscription_plans', []))
            ->reject(fn (array $plan) => (int) ($plan['id'] ?? 0) === $id)
            ->values()
            ->all();

        $this->putSettingArray('module_subscription_plans', $plans, 'Subscription plans');

        return back()->with('success', 'Plan deleted successfully.');
    }
}

