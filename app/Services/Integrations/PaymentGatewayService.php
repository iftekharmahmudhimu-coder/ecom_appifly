<?php

namespace App\Services\Integrations;

use App\Models\CmsSetting;

class PaymentGatewayService
{
    public function all(): array
    {
        return [
            'stripe' => $this->gatewayConfig('stripe'),
            'paypal' => $this->gatewayConfig('paypal'),
        ];
    }

    public function gatewayConfig(string $gateway): array
    {
        $gateway = strtolower($gateway);

        return match ($gateway) {
            'stripe' => $this->setting('module_payment_stripe', [
                'active' => true,
                'mode' => 'test',
                'secret_key' => '',
                'publishable_key' => '',
                'title' => 'Stripe',
                'logo_path' => null,
            ]),
            'paypal' => $this->setting('module_payment_paypal', [
                'active' => true,
                'mode' => 'test',
                'client_id' => '',
                'client_secret' => '',
                'title' => 'PayPal',
                'logo_path' => null,
            ]),
            default => [],
        };
    }

    public function isActive(string $gateway): bool
    {
        $config = $this->gatewayConfig($gateway);

        return ! empty($config) && (bool) ($config['active'] ?? false);
    }

    public function activeGateway(?string $preferredGateway = null): ?array
    {
        if ($preferredGateway && $this->isActive($preferredGateway)) {
            return ['gateway' => $preferredGateway, 'config' => $this->gatewayConfig($preferredGateway)];
        }

        foreach ($this->all() as $gateway => $config) {
            if (! empty($config['active'])) {
                return ['gateway' => $gateway, 'config' => $config];
            }
        }

        return null;
    }

    private function setting(string $key, array $default): array
    {
        $value = CmsSetting::get_setting($key, $default);

        return is_array($value) ? $value : $default;
    }
}
