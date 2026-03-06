<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SmsConfigurationsController extends Controller
{
    use InteractsWithModuleSettings;

    public function index()
    {
        return view('admin.sms_configurations.index', [
            'twilio' => $this->getSettingArray('module_sms_twilio', ['status' => 'inactive', 'sid' => '', 'token' => '', 'from' => '']),
            'telesign' => $this->getSettingArray('module_sms_telesign', ['status' => 'inactive', 'customer_id' => '', 'api_key' => '']),
        ]);
    }

    public function update(Request $request, string $provider): RedirectResponse
    {
        if ($provider === 'twilio') {
            $validated = $request->validate(['status' => ['required', 'in:active,inactive'], 'sid' => ['nullable', 'string'], 'token' => ['nullable', 'string'], 'from' => ['nullable', 'string']]);
        } elseif ($provider === 'telesign') {
            $validated = $request->validate(['status' => ['required', 'in:active,inactive'], 'customer_id' => ['nullable', 'string'], 'api_key' => ['nullable', 'string']]);
        } else {
            abort(404);
        }

        $this->putSettingArray('module_sms_' . $provider, $validated, strtoupper($provider) . ' SMS provider');
        if (($validated['status'] ?? 'inactive') === 'active') {
            $otherProvider = $provider === 'twilio' ? 'telesign' : 'twilio';
            $other = $this->getSettingArray(
                'module_sms_' . $otherProvider,
                $otherProvider === 'twilio'
                    ? ['status' => 'inactive', 'sid' => '', 'token' => '', 'from' => '']
                    : ['status' => 'inactive', 'customer_id' => '', 'api_key' => '']
            );
            $other['status'] = 'inactive';
            $this->putSettingArray('module_sms_' . $otherProvider, $other, strtoupper($otherProvider) . ' SMS provider');
        }

        return back()->with('success', strtoupper($provider) . ' settings updated.');
    }
}

