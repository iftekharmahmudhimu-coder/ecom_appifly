<?php

namespace App\Services\Integrations;

use App\Models\CmsSetting;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SmsGatewayService
{
    public function activeProvider(): ?string
    {
        $twilio = $this->twilioConfig();
        if (($twilio['status'] ?? 'inactive') === 'active') {
            return 'twilio';
        }

        $telesign = $this->telesignConfig();
        if (($telesign['status'] ?? 'inactive') === 'active') {
            return 'telesign';
        }

        return null;
    }

    public function send(string $to, string $message, ?string $provider = null): array
    {
        $provider = strtolower($provider ?: (string) $this->activeProvider());

        return match ($provider) {
            'twilio' => $this->sendViaTwilio($to, $message),
            'telesign' => $this->sendViaTelesign($to, $message),
            default => throw new RuntimeException('No active SMS provider found.'),
        };
    }

    public function twilioConfig(): array
    {
        return $this->setting('module_sms_twilio', [
            'status' => 'inactive',
            'sid' => '',
            'token' => '',
            'from' => '',
        ]);
    }

    public function telesignConfig(): array
    {
        return $this->setting('module_sms_telesign', [
            'status' => 'inactive',
            'customer_id' => '',
            'api_key' => '',
        ]);
    }

    private function sendViaTwilio(string $to, string $message): array
    {
        $config = $this->twilioConfig();

        if (($config['status'] ?? 'inactive') !== 'active') {
            throw new RuntimeException('Twilio is inactive.');
        }

        foreach (['sid', 'token', 'from'] as $required) {
            if (empty($config[$required])) {
                throw new RuntimeException('Twilio setting missing: ' . $required);
            }
        }

        $response = Http::asForm()
            ->withBasicAuth((string) $config['sid'], (string) $config['token'])
            ->post('https://api.twilio.com/2010-04-01/Accounts/' . $config['sid'] . '/Messages.json', [
                'To' => $to,
                'From' => $config['from'],
                'Body' => $message,
            ]);

        $body = $response->json();

        return [
            'ok' => $response->successful(),
            'provider' => 'twilio',
            'status' => $response->status(),
            'message_id' => $body['sid'] ?? null,
            'response' => $body ?: $response->body(),
        ];
    }

    private function sendViaTelesign(string $to, string $message): array
    {
        $config = $this->telesignConfig();

        if (($config['status'] ?? 'inactive') !== 'active') {
            throw new RuntimeException('Telesign is inactive.');
        }

        foreach (['customer_id', 'api_key'] as $required) {
            if (empty($config[$required])) {
                throw new RuntimeException('Telesign setting missing: ' . $required);
            }
        }

        $response = Http::asForm()
            ->withBasicAuth((string) $config['customer_id'], (string) $config['api_key'])
            ->post('https://rest-api.telesign.com/v1/messaging', [
                'phone_number' => $to,
                'message' => $message,
                'message_type' => 'ARN',
            ]);

        $body = $response->json();

        return [
            'ok' => $response->successful(),
            'provider' => 'telesign',
            'status' => $response->status(),
            'message_id' => $body['reference_id'] ?? null,
            'response' => $body ?: $response->body(),
        ];
    }

    private function setting(string $key, array $default): array
    {
        $value = CmsSetting::get_setting($key, $default);

        return is_array($value) ? $value : $default;
    }
}
