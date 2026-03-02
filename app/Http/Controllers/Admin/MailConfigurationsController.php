<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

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

        $mail = $this->getSettingArray('module_mail', ['mailer' => 'smtp', 'host' => 'mailpit', 'port' => 1025, 'username' => '', 'password' => '', 'encryption' => null, 'from_address' => 'hello@example.com']);
        $mailer = (string) ($mail['mailer'] ?? 'smtp');

        config([
            'mail.default' => $mailer,
            'mail.from.address' => $mail['from_address'] ?? config('mail.from.address'),
            'mail.from.name' => config('app.name'),
            'mail.mailers.smtp.host' => $mail['host'] ?? config('mail.mailers.smtp.host'),
            'mail.mailers.smtp.port' => (int) ($mail['port'] ?? config('mail.mailers.smtp.port')),
            'mail.mailers.smtp.username' => $mail['username'] ?? config('mail.mailers.smtp.username'),
            'mail.mailers.smtp.password' => $mail['password'] ?? config('mail.mailers.smtp.password'),
            'mail.mailers.smtp.encryption' => $mail['encryption'] ?: null,
        ]);

        try {
            Mail::mailer($mailer)->raw((string) $request->input('message'), function ($message) use ($request) {
                $message->to((string) $request->input('recipient'))
                    ->subject('Test email from ' . config('app.name'));
            });
        } catch (Throwable $exception) {
            return back()->with('error', 'Unable to send test email: ' . $exception->getMessage());
        }

        return back()->with('success', 'Test email sent to ' . $request->input('recipient') . '.');
    }
}

