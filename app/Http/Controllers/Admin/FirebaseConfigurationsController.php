<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use App\Models\PushNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\Integrations\FirebaseNotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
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
            'firebase_json' => ['required', 'file', 'mimes:json', 'max:4096'],
        ]);

        $current = $this->getSettingArray('module_firebase', ['json_path' => null]);
        if (! empty($current['json_path'])) {
            Storage::disk('public')->delete((string) $current['json_path']);
        }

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

    public function sendPush(Request $request, FirebaseNotificationService $firebaseNotificationService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:1000'],
            'recipient_ids' => ['required', 'array', 'min:1'],
            'recipient_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $users = User::query()
            ->whereIn('id', $validated['recipient_ids'])
            ->get(['id', 'user_meta']);

        if ($users->isEmpty()) {
            return back()->withErrors(['recipient_ids' => 'No valid recipients selected.']);
        }

        try {
            $result = $firebaseNotificationService->sendToUsers(
                $users,
                $validated['title'],
                $validated['message'],
                ['source' => 'admin_panel']
            );
        } catch (RuntimeException $exception) {
            return back()->withErrors(['firebase' => $exception->getMessage()]);
        }

        $pushNotification = PushNotification::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'device_type' => 'all',
            'created_by' => auth()->id(),
            'sent_at' => now(),
        ]);

        $tokenByUserId = $result['token_by_user_id'] ?? [];
        $recipientRows = [];
        foreach ($users as $user) {
            $recipientRows[] = [
                'push_notification_id' => $pushNotification->id,
                'user_id' => $user->id,
                'status' => isset($tokenByUserId[$user->id]) ? 'sent' : 'skipped_no_token',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('push_notification_recipients')->insert($recipientRows);

        return back()->with(
            'success',
            'Push notification sent. Sent: ' . (int) ($result['sent'] ?? 0) . ', failed: ' . (int) ($result['failed'] ?? 0)
        );
    }
}

