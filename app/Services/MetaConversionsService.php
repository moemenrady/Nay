<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MetaConversionsService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.meta.pixel_id'))
            && !empty(config('services.meta.access_token'));
    }

    public function generateEventId(string $prefix = 'evt'): string
    {
        return $prefix . '_' . Str::uuid()->toString();
    }

    public function currency(): string
    {
        return (string) config('services.meta.currency', 'EGP');
    }

    /**
     * Send an event to Meta Conversions API (server-side).
     * Always fails gracefully so it never disrupts user checkout/browsing.
     */
    public function sendEvent(
        string $eventName,
        array $customData = [],
        ?string $eventId = null,
        ?Request $request = null,
        array $extraUserData = []
    ): string {
        $eventId = $eventId ?: $this->generateEventId(strtolower($eventName));

        if (!$this->isConfigured()) {
            return $eventId;
        }

        $request = $request ?: request();
        $pixelId = config('services.meta.pixel_id');
        $accessToken = config('services.meta.access_token');
        $apiVersion = config('services.meta.api_version', 'v21.0');
        $testEventCode = config('services.meta.test_event_code');

        $event = [
            'event_name' => $eventName,
            'event_time' => time(),
            'event_id' => $eventId,
            'action_source' => 'website',
            'event_source_url' => $request->fullUrl(),
            'user_data' => $this->buildUserData($request, $extraUserData),
        ];

        if (!empty($customData)) {
            $event['custom_data'] = $customData;
        }

        $payload = [
            'data' => [$event],
        ];

        if (!empty($testEventCode)) {
            $payload['test_event_code'] = $testEventCode;
        }

        try {
            $url = "https://graph.facebook.com/{$apiVersion}/{$pixelId}/events";
            $response = Http::timeout(4)
                ->asJson()
                ->post($url . '?access_token=' . urlencode($accessToken), $payload);

            if ($response->failed()) {
                Log::warning('Meta CAPI request failed', [
                    'event_name' => $eventName,
                    'event_id' => $eventId,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Meta CAPI exception', [
                'event_name' => $eventName,
                'event_id' => $eventId,
                'message' => $e->getMessage(),
            ]);
        }

        return $eventId;
    }

    private function buildUserData(Request $request, array $extra = []): array
    {
        $userData = [
            'client_ip_address' => $request->ip(),
            'client_user_agent' => (string) $request->userAgent(),
        ];

        if ($fbp = $request->cookie('_fbp')) {
            $userData['fbp'] = $fbp;
        }

        if ($fbc = $request->cookie('_fbc')) {
            $userData['fbc'] = $fbc;
        }

        $user = $request->user();

        $email = $extra['email'] ?? optional($user)->email;
        if (!empty($email)) {
            $userData['em'] = [$this->hash($email)];
        }

        $phone = $extra['phone'] ?? optional($user)->phone ?? null;
        if (!empty($phone)) {
            $normalizedPhone = preg_replace('/\D+/', '', $phone);
            if ($normalizedPhone !== '') {
                $userData['ph'] = [$this->hash($normalizedPhone)];
            }
        }

        if (!empty($extra['first_name'])) {
            $userData['fn'] = [$this->hash($extra['first_name'])];
        }

        if (!empty($extra['last_name'])) {
            $userData['ln'] = [$this->hash($extra['last_name'])];
        }

        if (!empty($extra['city'])) {
            $userData['ct'] = [$this->hash($extra['city'])];
        }

        if (!empty($extra['state'])) {
            $userData['st'] = [$this->hash($extra['state'])];
        }

        if (!empty($extra['postal_code'])) {
            $userData['zp'] = [$this->hash($extra['postal_code'])];
        }

        $country = $extra['country'] ?? 'eg';
        if (!empty($country)) {
            $userData['country'] = [$this->hash($country)];
        }

        if ($user) {
            $userData['external_id'] = [$this->hash((string) $user->id)];
        }

        return array_filter($userData, fn ($value) => $value !== null && $value !== '');
    }

    private function hash(string $value): string
    {
        return hash('sha256', mb_strtolower(trim($value)));
    }
}
