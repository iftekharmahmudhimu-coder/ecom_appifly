<?php

namespace App\Services\Integrations;

use App\Models\CmsSetting;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PusherService
{
    public function isConfigured(): bool
    {
        $config = $this->config();

        return ! empty($config['app_id'])
            && ! empty($config['app_key'])
            && ! empty($config['app_secret'])
            && ! empty($config['cluster']);
    }

    public function trigger(string $channel, string $event, array $data = [], ?string $socketId = null): array
    {
        $config = $this->config();

        if (! $this->isConfigured()) {
            throw new RuntimeException('Pusher is not configured.');
        }

        $bodyPayload = [
            'name' => $event,
            'channels' => [$channel],
            'data' => json_encode($data, JSON_UNESCAPED_UNICODE),
        ];

        if ($socketId) {
            $bodyPayload['socket_id'] = $socketId;
        }

        $path = '/apps/' . $config['app_id'] . '/events';
        $body = json_encode($bodyPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $params = [
            'auth_key' => $config['app_key'],
            'auth_timestamp' => time(),
            'auth_version' => '1.0',
            'body_md5' => md5((string) $body),
        ];

        ksort($params);

        $queryString = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        $signatureBase = "POST\n{$path}\n{$queryString}";

        $params['auth_signature'] = hash_hmac('sha256', $signatureBase, $config['app_secret']);

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->withBody((string) $body, 'application/json')
            ->post('https://api-' . $config['cluster'] . '.pusher.com' . $path . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986));

        return [
            'ok' => $response->successful(),
            'status' => $response->status(),
            'response' => $response->json() ?? $response->body(),
        ];
    }

    public function config(): array
    {
        return $this->setting('module_pusher', [
            'app_id' => '',
            'app_key' => '',
            'app_secret' => '',
            'cluster' => 'mt1',
        ]);
    }

    private function setting(string $key, array $default): array
    {
        $value = CmsSetting::get_setting($key, $default);

        return is_array($value) ? $value : $default;
    }
}
