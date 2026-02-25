<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;

class FirebaseConfigurationsController extends Controller
{
    use InteractsWithModuleSettings;

    public function index()
    {
        return view('admin.firebase_configurations.index', [
            'firebase' => $this->getSettingArray('module_firebase', ['json_path' => null]),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'firebase_json' => ['required', 'file', 'mimes:json', 'max:2048'],
        ]);

        $path = $validated['firebase_json']->store('module-studio/firebase', 'public');
        $this->putSettingArray('module_firebase', ['json_path' => $path], 'Firebase configuration');

        return back()->with('success', 'Firebase JSON uploaded successfully.');
    }

    public function pushIndex(Request $request)
    {
        if ($request->ajax()) {
            $users = User::query()->select('id', 'name', 'email')->latest();

            return DataTables::of($users)
                ->addColumn('select', fn ($row) => '<input type="checkbox" name="recipient_ids[]" value="' . $row->id . '">')
                ->rawColumns(['select'])
                ->make(true);
        }

        return view('admin.push_notifications.index', [
            'firebase' => $this->getSettingArray('module_firebase', ['json_path' => null]),
            'table_id' => 'push-users-table',
            'url' => route('admin.push_notifications.index'),
            'columns' => [
                ['data' => 'select', 'name' => 'select', 'th' => 'Select', 'orderable' => false],
                ['data' => 'name', 'name' => 'name', 'th' => 'Name'],
                ['data' => 'email', 'name' => 'email', 'th' => 'Email Address'],
            ],
        ]);
    }

    public function sendPush(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:1000'],
            'recipient_ids' => ['array'],
        ]);

        return back()->with('success', 'Push notification request submitted successfully.');
    }
}

