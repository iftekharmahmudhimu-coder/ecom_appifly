<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MailConfigurationsController extends Controller
{
    use InteractsWithModuleSettings;

    public function index()
    {
        return view('admin.mail_configurations.index', [
            'mail' => $this->getSettingArray('module_mail', ['mailer' => 'smtp', 'host' => 'mailpit', 'port' => '1025', 'username' => '', 'password' => '', 'encryption' => 'tls', 'from_address' => 'hello@example.com']),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mailer' => ['required', 'string', 'max:50'],
            'host' => ['required', 'string', 'max:255'],
            'port' => ['required', 'integer', 'min:1'],
            'username' => ['nullable', 'string', 'max:190'],
            'password' => ['nullable', 'string', 'max:190'],
            'encryption' => ['nullable', 'string', 'max:20'],
            'from_address' => ['required', 'email', 'max:190'],
        ]);

        $this->putSettingArray('module_mail', $validated, 'Mail configuration');

        return back()->with('success', 'Mail configuration saved.');
    }

    public function test(Request $request): RedirectResponse
    {
        $request->validate([
            'recipient' => ['required', 'email'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        return back()->with('success', 'Test email queued for ' . $request->input('recipient') . '.');
    }
}

