<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentGatewaysController extends Controller
{
    use InteractsWithModuleSettings;

    public function index()
    {
        return view('admin.payment_gateways.index', [
            'stripe' => $this->getSettingArray('module_payment_stripe', ['active' => true, 'mode' => 'Test', 'secret_key' => '', 'publishable_key' => '', 'title' => 'Stripe']),
            'paypal' => $this->getSettingArray('module_payment_paypal', ['active' => true, 'mode' => 'Test', 'client_id' => '', 'client_secret' => '', 'title' => 'PayPal']),
        ]);
    }

    public function update(Request $request, string $gateway): RedirectResponse
    {
        if (!in_array($gateway, ['stripe', 'paypal'], true)) {
            abort(404);
        }

        $rules = $gateway === 'stripe'
            ? ['mode' => ['required', 'string'], 'secret_key' => ['required', 'string'], 'publishable_key' => ['required', 'string'], 'title' => ['required', 'string'], 'active' => ['nullable', 'boolean']]
            : ['mode' => ['required', 'string'], 'client_id' => ['required', 'string'], 'client_secret' => ['required', 'string'], 'title' => ['required', 'string'], 'active' => ['nullable', 'boolean']];

        $validated = $request->validate($rules);
        $validated['active'] = (bool) ($validated['active'] ?? false);
        $this->putSettingArray('module_payment_' . $gateway, $validated, ucfirst($gateway) . ' gateway');

        return back()->with('success', ucfirst($gateway) . ' settings updated.');
    }
}

