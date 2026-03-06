<?php

namespace App\Services\Integrations;

use App\Models\CmsSetting;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class FirebaseNotificationService
{
    public function isConfigured(): bool
    {
        $settings = $this->settings();
        $jsonPath = (string) ($settings['json_path'] ?? '');

        return $jsonPath !== '' && Storage::disk('public')->exists($jsonPath);
    }

    public function sendToToken(string $token, string $title, string $message, array $data = []): array
    {
        return $this->sendMessage(['token' => $token], $title, $message, $data);
    }

    public function sendToTokens(array $tokens, string $title, string $message, array $data = []): array
    {
        $tokens = array_values(array_unique(array_filter($tokens)));
        $sent = 0;
        $failed = 0;
        $responses = [];

        foreach ($tokens as $token) {
            $result = $this->sendToToken((string) $token, $title, $message, $data);
            $responses[] = $result;

            if (! empty($result['ok'])) {
                $sent++;
            } else {
                $failed++;
            }
        }

        return [
            'sent' => $sent,
            'failed' => $failed,
            'total' => count($tokens),
            'results' => $responses,
        ];
    }

    public function sendToUsers(iterable $users, string $title, string $message, array $data = []): array
    {
        $tokens = [];
        $tokenByUserId = [];

        foreach ($users as $user) {
            $token = $this->extractUserFcmToken($user);
            if ($token) {
                $tokens[] = $token;
                $tokenByUserId[(int) $user->id] = $token;
            }
        }

        $result = $this->sendToTokens($tokens, $title, $message, $data);
        $result['token_by_user_id'] = $tokenByUserId;

        return $result;
    }

    public function extractUserFcmToken(object $user): ?string
    {
        $meta = $user->user_meta ?? null;
        if (is_string($meta) && $meta !== '') {
            $decoded = json_decode($meta, true);
            $meta = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
        }

        if (! is_array($meta)) {
            return null;
        }

        foreach (['fcm_token', 'firebase_token', 'device_token', 'notification_token'] as $key) {
            $token = (string) Arr::get($meta, $key, '');
            if ($token !== '') {
                return $token;
            }
        }

        $deviceTokens = Arr::get($meta, 'device_tokens', []);
        if (is_array($deviceTokens)) {
            $first = (string) ($deviceTokens[0] ?? '');

            return $first !== '' ? $first : null;
        }

        return null;
    }

    private function sendMessage(array $target, string $title, string $message, array $data = []): array
    {
        $serviceAccount = $this->serviceAccount();
        $projectId = (string) ($serviceAccount['project_id'] ?? '');

        if ($projectId === '') {
            throw new RuntimeException('Firebase project_id is missing in service account JSON.');
        }

        $payload = [
            'message' => array_merge($target, [
                'notification' => [
                    'title' => $title,
                    'body' => $message,
                ],
                'data' => $this->stringifyData($data),
            ]),
        ];

        $response = Http::withToken($this->accessToken())
            ->acceptJson()
            ->post('https://fcm.googleapis.com/v1/projects/' . $projectId . '/messages:send', $payload);

        return [
            'ok' => $response->successful(),
            'status' => $response->status(),
            'response' => $response->json() ?? $response->body(),
        ];
    }

    private function stringifyData(array $data): array
    {
        $result = [];

        foreach ($data as $key => $value) {
            if (is_scalar($value) || $value === null) {
                $result[(string) $key] = (string) $value;
            } else {
                $result[(string) $key] = json_encode($value, JSON_UNESCAPED_UNICODE);
            }
        }

        return $result;
    }

    private function accessToken(): string
    {
        $serviceAccount = $this->serviceAccount();

        $cacheKey = 'firebase_access_token_' . md5((string) ($serviceAccount['client_email'] ?? 'unknown'));

        return Cache::remember($cacheKey, now()->addMinutes(50), function () use ($serviceAccount) {
            $jwt = $this->createJwt($serviceAccount);

            $response = Http::asForm()
                ->post('https://oauth2.googleapis.com/token', [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion' => $jwt,
                ]);

            if (! $response->successful()) {
                throw new RuntimeException('Failed to get Firebase access token: ' . $response->body());
            }

            return (string) ($response->json()['access_token'] ?? '');
        });
    }

    private function createJwt(array $serviceAccount): string
    {
        $privateKey = (string) ($serviceAccount['private_key'] ?? '');
        $clientEmail = (string) ($serviceAccount['client_email'] ?? '');

        if ($privateKey === '' || $clientEmail === '') {
            throw new RuntimeException('Invalid Firebase service account credentials.');
        }

        $now = time();

        $header = ['alg' => 'RS256', 'typ' => 'JWT'];
        $claimSet = [
            'iss' => $clientEmail,
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => $now + 3600,
            'iat' => $now,
        ];

        $segments = [
            $this->base64UrlEncode(json_encode($header, JSON_UNESCAPED_SLASHES)),
            $this->base64UrlEncode(json_encode($claimSet, JSON_UNESCAPED_SLASHES)),
        ];

        $signatureInput = implode('.', $segments);
        $signature = '';

        $signed = openssl_sign($signatureInput, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        if (! $signed) {
            throw new RuntimeException('Unable to sign Firebase JWT.');
        }

        $segments[] = $this->base64UrlEncode($signature);

        return implode('.', $segments);
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function serviceAccount(): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Firebase configuration is missing.');
        }

        $settings = $this->settings();
        $jsonPath = (string) $settings['json_path'];
        $absolutePath = Storage::disk('public')->path($jsonPath);

        if (! is_file($absolutePath)) {
            throw new RuntimeException('Firebase JSON file not found.');
        }

        $raw = file_get_contents($absolutePath);
        $decoded = json_decode((string) $raw, true);

        if (! is_array($decoded)) {
            throw new RuntimeException('Invalid Firebase JSON file.');
        }

        return $decoded;
    }

    private function settings(): array
    {
        $default = ['json_path' => null];
        $value = CmsSetting::get_setting('module_firebase', $default);

        return is_array($value) ? $value : $default;
    }
}
