<?php

namespace App\Services;

use App\Models\ManagedSystem;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SubsystemBridgeService
{
    /**
     * Build a 60-second HMAC-SHA256 signed passwordless SSO URL for jumping
     * from Likha Hub straight into a subsystem's admin panel without re-login.
     */
    public function buildSsoRedirectUrl(ManagedSystem $system, User $user): string
    {
        $email = strtolower(trim($user->email));
        $ts = (string) now()->timestamp;
        $nonce = Str::random(16);
        $sig = hash_hmac('sha256', "{$email}|{$ts}|{$nonce}", $system->telemetry_api_key);

        $query = http_build_query([
            'email' => $email,
            'name' => $user->name,
            'ts' => $ts,
            'nonce' => $nonce,
            'sig' => $sig,
        ]);

        $target = $system->resolvedSsoUrl();
        $separator = str_contains($target, '?') ? '&' : '?';

        return $target . $separator . $query;
    }

    /**
     * Fetch live transactions & overview directly from a subsystem's protected monitor API
     * using its X-Likha-Key (no direct cross-DB exposure or re-login needed).
     */
    public function fetchLiveTransactions(ManagedSystem $system, array $filters = []): array
    {
        $url = $system->resolvedMonitorApiUrl();

        try {
            $response = Http::timeout(8)
                ->acceptJson()
                ->withHeaders([
                    'X-Likha-Key' => $system->telemetry_api_key,
                    'User-Agent' => 'LikhaHubBridge/1.0',
                ])
                ->get($url, array_filter([
                    'limit' => $filters['limit'] ?? 30,
                    'search' => $filters['search'] ?? null,
                    'date_from' => $filters['date_from'] ?? null,
                    'date_to' => $filters['date_to'] ?? null,
                    'tenant_id' => $filters['tenant_id'] ?? null,
                ], fn ($v) => $v !== null && $v !== ''));

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'url' => $url,
                    'error' => "Subsystem returned HTTP {$response->status()}: " . mb_substr((string) ($response->json('message') ?? $response->body()), 0, 220),
                    'summary' => [],
                    'transactions' => [],
                    'tenants' => [],
                ];
            }

            $json = $response->json();

            return [
                'ok' => true,
                'url' => $url,
                'error' => null,
                'summary' => $json['summary'] ?? [],
                'transactions' => $json['transactions'] ?? [],
                'tenants' => $json['tenants'] ?? [],
                'fetched_at' => now()->toDateTimeString(),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'url' => $url,
                'error' => mb_substr($e->getMessage(), 0, 260),
                'summary' => [],
                'transactions' => [],
                'tenants' => [],
            ];
        }
    }
}
