<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentGatewaysController extends Controller
{
    use InteractsWithModuleSettings;

    public function index()
    {
        $stripe = $this->getSettingArray('module_payment_stripe', ['active' => true, 'mode' => 'test', 'secret_key' => '', 'publishable_key' => '', 'title' => 'Stripe', 'logo_path' => null]);
        $paypal = $this->getSettingArray('module_payment_paypal', ['active' => true, 'mode' => 'test', 'client_id' => '', 'client_secret' => '', 'title' => 'PayPal', 'logo_path' => null]);
        $stripe['mode'] = strtolower((string) ($stripe['mode'] ?? 'test'));
        $paypal['mode'] = strtolower((string) ($paypal['mode'] ?? 'test'));

        return view('admin.payment_gateways.index', [
            'stripe' => $stripe,
            'paypal' => $paypal,
        ]);
    }

    public function update(Request $request, string $gateway): RedirectResponse
    {
        if (!in_array($gateway, ['stripe', 'paypal'], true)) {
            abort(404);
        }

        $rules = $gateway === 'stripe'
            ? ['mode' => ['required', 'in:test,live'], 'secret_key' => ['required', 'string'], 'publishable_key' => ['required', 'string'], 'title' => ['required', 'string', 'max:120'], 'active' => ['nullable', 'boolean'], 'logo' => ['nullable', 'image', 'max:2048']]
            : ['mode' => ['required', 'in:test,live'], 'client_id' => ['required', 'string'], 'client_secret' => ['required', 'string'], 'title' => ['required', 'string', 'max:120'], 'active' => ['nullable', 'boolean'], 'logo' => ['nullable', 'image', 'max:2048']];

        $validated = $request->validate($rules);
        $current = $this->getSettingArray('module_payment_' . $gateway, []);
        $validated['active'] = (bool) ($validated['active'] ?? false);

        if ($request->hasFile('logo')) {
            if (!empty($current['logo_path'])) {
                Storage::disk('public')->delete((string) $current['logo_path']);
            }
            $validated['logo_path'] = $request->file('logo')->store('module-studio/payment-gateways', 'public');
        } else {
            $validated['logo_path'] = $current['logo_path'] ?? null;
        }

        unset($validated['logo']);
        $this->putSettingArray('module_payment_' . $gateway, $validated, ucfirst($gateway) . ' gateway');

        return back()->with('success', ucfirst($gateway) . ' settings updated.');
    }
}

