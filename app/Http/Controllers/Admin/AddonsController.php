<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class AddonsController extends Controller
{
    use InteractsWithModuleSettings;

    public function index(Request $request)
    {
        $addons = collect($this->getSettingArray('module_addons', [
            ['id' => 1, 'name' => 'Purchase Extension', 'version' => '1.0.0', 'purchase_key' => '--', 'enabled' => true],
        ]))->values();

        if ($request->ajax()) {
            return DataTables::of($addons)
                ->addColumn('enabled_status', fn ($row) => !empty($row['enabled']) ? 'Enabled' : 'Disabled')
                ->addColumn('action', function ($row) {
                    $label = !empty($row['enabled']) ? 'Disable' : 'Enable';
                    $color = !empty($row['enabled']) ? 'red' : 'green';

                    return '<form method="POST" action="' . route('admin.addons.toggle', (int) ($row['id'] ?? 0)) . '">' . csrf_field() . '<button type="submit" class="inline-flex items-center gap-1 rounded-md bg-' . $color . '-50 px-2.5 py-1 text-xs font-semibold text-' . $color . '-700 hover:bg-' . $color . '-100"><i class="fas fa-power-off"></i><span>' . $label . '</span></button></form>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.addons.index', [
            'title' => 'Addons & Plugins',
            'page_title' => 'Addons & Plugins',
            'table_id' => 'addons-table',
            'url' => route('admin.addons.index'),
            'columns' => [
                ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
                ['data' => 'version', 'name' => 'version', 'th' => 'Version'],
                ['data' => 'purchase_key', 'name' => 'purchase_key', 'th' => 'Purchase Key'],
                ['data' => 'enabled_status', 'name' => 'enabled_status', 'th' => 'Status'],
                ['data' => 'action', 'name' => 'action', 'th' => 'Action', 'orderable' => false],
            ],
        ]);
    }

    public function upload(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'addon_zip' => ['required', 'file', 'mimes:zip', 'max:10240'],
        ]);

        $file = $validated['addon_zip'];
        $addons = $this->getSettingArray('module_addons', []);
        $addons[] = [
            'id' => (int) collect($addons)->max('id') + 1,
            'name' => Str::of($file->getClientOriginalName())->beforeLast('.zip')->title()->toString(),
            'version' => '1.0.0',
            'purchase_key' => '--',
            'enabled' => true,
        ];

        $this->putSettingArray('module_addons', $addons, 'Installed addons');

        return back()->with('success', 'Addon uploaded successfully.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $addons = collect($this->getSettingArray('module_addons', []))
            ->map(function (array $addon) use ($id) {
                if ((int) ($addon['id'] ?? 0) === $id) {
                    $addon['enabled'] = !((bool) ($addon['enabled'] ?? false));
                }

                return $addon;
            })->values()->all();

        $this->putSettingArray('module_addons', $addons, 'Installed addons');

        return back()->with('success', 'Addon state updated.');
    }
}

