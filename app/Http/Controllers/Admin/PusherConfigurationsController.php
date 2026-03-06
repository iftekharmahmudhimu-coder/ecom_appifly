<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PusherConfigurationsController extends Controller
{
    use InteractsWithModuleSettings;

    public function index()
    {
        return view('admin.pusher_configurations.index', [
            'pusher' => $this->getSettingArray('module_pusher', ['app_id' => '', 'app_key' => '', 'app_secret' => '', 'cluster' => 'mt1']),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'app_id' => ['required', 'string', 'max:100'],
            'app_key' => ['required', 'string', 'max:200'],
            'app_secret' => ['required', 'string', 'max:200'],
            'cluster' => ['required', 'string', 'max:50'],
        ]);

        $this->putSettingArray('module_pusher', $validated, 'Pusher configuration');

        return back()->with('success', 'Pusher configuration updated.');
    }
}

