<?php

namespace App\Http\Controllers\Api\SSO;

use App\Http\Controllers\Controller;
use App\Models\SSO\SsoAppAccess;
use App\Models\SSO\SsoHandoff;
use App\Models\SSO\SsoIdentity;
use App\Models\SSO\SsoToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CentralSsoController extends Controller
{
    public static function appRegistry(): array
    {
        return [
            'retail_pos' => [
                'key' => 'retail_pos',
                'name' => 'AnMari POS',
                'subtitle' => 'Retail, Grocery, Sari-Sari, Hardware & E-Wallet',
                'scheme' => 'anmaripos://sso',
                'api_base' => env('ANMARI_RETAIL_API_URL', 'https://pos.likhatechnologies.online'),
                'package' => 'pos.anmari.com',
                'accent' => '#2563EB',
                'play_store_url' => env('ANMARI_POS_PLAY_STORE_URL', '') ?: null,
                'download_url' => env('ANMARI_POS_DRIVE_URL', 'https://likhatechnologies.online/downloads'),
            ],
            'resto_cafe' => [
                'key' => 'resto_cafe',
                'name' => 'AnMari Resto',
                'subtitle' => 'Cafés, Restaurants, Tables & Kitchen KOT',
                'scheme' => 'anmariresto://sso',
                'api_base' => env('ANMARI_CAFE_API_URL', 'https://pos.likhatechnologies.online'),
                'package' => 'resto.anmari.com',
                'accent' => '#B45309',
                'play_store_url' => env('ANMARI_RESTO_PLAY_STORE_URL', '') ?: null,
                'download_url' => env('ANMARI_RESTO_DRIVE_URL', 'https://likhatechnologies.online/downloads'),
            ],
        ];
    }

    private function resolveBearerIdentity(Request $request): ?SsoIdentity
    {
        $raw = (string) $request->bearerToken();
        if ($raw === '') {
            return null;
        }
        $decoded = base64_decode($raw, true);
        if ($decoded === false || !str_contains($decoded, '|')) {
            return null;
        }
        [$idPart, $secret] = explode('|', $decoded, 2);
        $token = SsoToken::with('identity')
            ->where('identity_id', (int) $idPart)
            ->where('token_hash', hash('sha256', $secret))
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$token || !$token->identity || $token->identity->status !== 'active') {
            return null;
        }

        $token->update(['last_used_at' => now()]);
        return $token->identity;
    }

    private function issueToken(SsoIdentity $identity, string $appKey, string $deviceName): string
    {
        $secret = Str::random(60);
        SsoToken::create([
            'identity_id' => $identity->id,
            'token_hash' => hash('sha256', $secret),
            'app_key' => $appKey,
            'device_name' => Str::limit($deviceName, 120),
            'last_used_at' => now(),
            'expires_at' => now()->addDays(90),
        ]);
        $identity->update(['last_login_at' => now()]);

        return base64_encode($identity->id . '|' . $secret);
    }

    private function checkAccess(SsoIdentity $identity, string $appKey): array
    {
        $registry = self::appRegistry();
        if (!isset($registry[$appKey])) {
            return ['allowed' => false, 'reason' => 'Unknown AnMari application.'];
        }
        if ($identity->status !== 'active') {
            return ['allowed' => false, 'reason' => 'Your AnMari account is currently suspended.'];
        }

        $rule = SsoAppAccess::where('identity_id', $identity->id)
            ->where('app_key', $appKey)
            ->first();

        if (!$rule) {
            return [
                'allowed' => false,
                'reason' => 'You have not availed ' . $registry[$appKey]['name'] . ' yet. Contact AnMari Support to activate.',
            ];
        }

        if (!$rule->is_enabled) {
            return [
                'allowed' => false,
                'reason' => $rule->restriction_reason ?: ('Access to ' . $registry[$appKey]['name'] . ' is restricted.'),
            ];
        }
        if ($rule->expires_at && now()->greaterThan($rule->expires_at)) {
            return [
                'allowed' => false,
                'reason' => $registry[$appKey]['name'] . ' access has expired.',
            ];
        }

        return ['allowed' => true, 'reason' => null];
    }

    private function buildAppMatrix(SsoIdentity $identity): array
    {
        $out = [];
        foreach (self::appRegistry() as $key => $meta) {
            $check = $this->checkAccess($identity, $key);
            $out[] = array_merge($meta, [
                'allowed' => $check['allowed'],
                'restriction_reason' => $check['reason'],
            ]);
        }
        return $out;
    }

    private function formatIdentity(SsoIdentity $identity): array
    {
        $email = strtolower(trim((string) $identity->email));
        $allowedSa = array_filter(array_map(
            fn ($e) => strtolower(trim($e)),
            explode(',', (string) env('GOOGLE_ALLOWED_EMAILS', ''))
        ));
        $isSuperAdmin = in_array($email, $allowedSa, true)
            || \App\Models\User::whereRaw('LOWER(email) = ?', [$email])->exists();

        return [
            'id' => (int) $identity->id,
            'uuid' => (string) $identity->uuid,
            'name' => (string) $identity->name,
            'email' => (string) $identity->email,
            'phone' => $identity->phone,
            'business_name' => $identity->business_name,
            'external_tenant_id' => $identity->external_tenant_id,
            'avatar' => $identity->avatar,
            'has_quick_pin' => !empty($identity->quick_pin_hash),
            'is_super_admin' => $isSuperAdmin,
            'status' => (string) $identity->status,
        ];
    }

    /**
     * POST /api/v1/sso/login
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login' => 'required|string|max:160',
            'password' => 'required|string',
            'app_key' => 'nullable|string|max:40',
            'device_name' => 'nullable|string|max:120',
        ]);

        $login = strtolower(trim($validated['login']));
        $identity = SsoIdentity::where('email', $login)
            ->orWhere('phone', trim($validated['login']))
            ->first();

        if (!$identity || !$identity->password || !Hash::check($validated['password'], $identity->password)) {
            return response()->json(['success' => false, 'message' => 'Invalid AnMari account credentials.'], 401);
        }

        $appKey = $validated['app_key'] ?? 'retail_pos';
        $access = $this->checkAccess($identity, $appKey);
        if (!$access['allowed']) {
            return response()->json([
                'success' => false,
                'restricted' => true,
                'message' => $access['reason'],
            ], 403);
        }

        $token = $this->issueToken($identity, $appKey, (string) ($validated['device_name'] ?? 'AnMari App'));

        return response()->json([
            'success' => true,
            'token' => $token,
            'identity' => $this->formatIdentity($identity),
            'apps' => $this->buildAppMatrix($identity),
        ]);
    }

    /**
     * POST /api/v1/sso/pin-login
     */
    public function pinLogin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login' => 'required|string|max:160',
            'pin' => 'required|string|size:6',
            'app_key' => 'nullable|string|max:40',
            'device_name' => 'nullable|string|max:120',
        ]);

        $login = strtolower(trim($validated['login']));
        $identity = SsoIdentity::where('email', $login)
            ->orWhere('phone', trim($validated['login']))
            ->first();

        if (!$identity || !$identity->quick_pin_hash || !Hash::check($validated['pin'], $identity->quick_pin_hash)) {
            return response()->json(['success' => false, 'message' => 'Incorrect 6-digit Quick PIN.'], 401);
        }

        $appKey = $validated['app_key'] ?? 'retail_pos';
        $access = $this->checkAccess($identity, $appKey);
        if (!$access['allowed']) {
            return response()->json([
                'success' => false,
                'restricted' => true,
                'message' => $access['reason'],
            ], 403);
        }

        $token = $this->issueToken($identity, $appKey, (string) ($validated['device_name'] ?? 'AnMari App (PIN)'));

        return response()->json([
            'success' => true,
            'token' => $token,
            'identity' => $this->formatIdentity($identity),
            'apps' => $this->buildAppMatrix($identity),
        ]);
    }

    /**
     * GET /api/v1/sso/me
     */
    public function me(Request $request): JsonResponse
    {
        $identity = $this->resolveBearerIdentity($request);
        if (!$identity) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired SSO session.'], 401);
        }

        return response()->json([
            'success' => true,
            'identity' => $this->formatIdentity($identity),
            'apps' => $this->buildAppMatrix($identity),
        ]);
    }

    /**
     * GET /api/v1/sso/apps
     */
    public function apps(Request $request): JsonResponse
    {
        $identity = $this->resolveBearerIdentity($request);
        if (!$identity) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'success' => true,
            'apps' => $this->buildAppMatrix($identity),
        ]);
    }

    /**
     * POST /api/v1/sso/pin
     */
    public function setQuickPin(Request $request): JsonResponse
    {
        $identity = $this->resolveBearerIdentity($request);
        if (!$identity) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $validated = $request->validate(['pin' => 'required|digits:6']);
        $identity->update(['quick_pin_hash' => Hash::make($validated['pin'])]);

        return response()->json(['success' => true, 'message' => 'AnMari Central Quick PIN updated.']);
    }

    /**
     * POST /api/v1/sso/handoff
     */
    public function createHandoff(Request $request): JsonResponse
    {
        $identity = $this->resolveBearerIdentity($request);
        if (!$identity) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $validated = $request->validate([
            'target_app' => 'required|string|max:40',
            'source_app' => 'nullable|string|max:40',
        ]);

        $targetApp = $validated['target_app'];
        $access = $this->checkAccess($identity, $targetApp);
        if (!$access['allowed']) {
            return response()->json([
                'success' => false,
                'restricted' => true,
                'message' => $access['reason'],
            ], 403);
        }

        $plainCode = Str::random(48);
        SsoHandoff::create([
            'identity_id' => $identity->id,
            'source_app' => $validated['source_app'] ?? 'retail_pos',
            'target_app' => $targetApp,
            'code_hash' => hash('sha256', $plainCode),
            'expires_at' => now()->addSeconds(60),
            'ip_address' => $request->ip(),
        ]);

        $baseScheme = self::appRegistry()[$targetApp]['scheme'];
        $sep = str_contains($baseScheme, '?') ? '&' : '?';

        return response()->json([
            'success' => true,
            'sso_code' => $plainCode,
            'target_app' => $targetApp,
            'launch_url' => $baseScheme . $sep . 'code=' . urlencode($plainCode),
            'expires_in' => 60,
        ]);
    }

    /**
     * POST /api/v1/sso/exchange
     */
    public function exchangeHandoff(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|min:20|max:128',
            'app_key' => 'required|string|max:40',
            'device_name' => 'nullable|string|max:120',
        ]);

        $handoff = SsoHandoff::with('identity')
            ->where('code_hash', hash('sha256', trim($validated['code'])))
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$handoff || !$handoff->identity) {
            return response()->json(['success' => false, 'message' => 'SSO handoff link is invalid or expired.'], 401);
        }

        if ($handoff->target_app !== $validated['app_key']) {
            return response()->json(['success' => false, 'message' => 'SSO handoff does not match this app.'], 403);
        }

        $access = $this->checkAccess($handoff->identity, $validated['app_key']);
        if (!$access['allowed']) {
            return response()->json([
                'success' => false,
                'restricted' => true,
                'message' => $access['reason'],
            ], 403);
        }

        $handoff->update(['used_at' => now()]);
        $token = $this->issueToken(
            $handoff->identity,
            $validated['app_key'],
            (string) ($validated['device_name'] ?? ('AnMari SSO · ' . $validated['app_key']))
        );

        return response()->json([
            'success' => true,
            'token' => $token,
            'identity' => $this->formatIdentity($handoff->identity),
            'apps' => $this->buildAppMatrix($handoff->identity),
        ]);
    }

    /**
     * POST /api/v1/sso/sync-identity
     * Server-to-server bridge: allows specific apps (like saas_pos) to mirror direct logins into Central SSO.
     */
    public function syncIdentity(Request $request): JsonResponse
    {
        $expectedKey = (string) env('ANMARI_SSO_BRIDGE_KEY', '');
        $providedKey = (string) $request->header('X-AnMari-SSO-Key', '');
        if ($expectedKey !== '' && !hash_equals($expectedKey, $providedKey)) {
            return response()->json(['success' => false, 'message' => 'Invalid SSO bridge key.'], 401);
        }

        $validated = $request->validate([
            'email' => 'required|email|max:160',
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:40',
            'business_name' => 'nullable|string|max:160',
            'external_tenant_id' => 'nullable|integer',
            'password_hash' => 'nullable|string',
            'quick_pin_hash' => 'nullable|string',
            'google_id' => 'nullable|string|max:120',
            'status' => 'nullable|in:active,suspended',
        ]);

        $email = strtolower(trim($validated['email']));
        $identity = SsoIdentity::firstOrNew(['email' => $email]);
        if (!$identity->exists) {
            $identity->uuid = (string) Str::uuid();
        }

        $identity->name = trim($validated['name']);
        if (isset($validated['phone'])) $identity->phone = $validated['phone'];
        if (isset($validated['business_name'])) $identity->business_name = $validated['business_name'];
        if (isset($validated['external_tenant_id'])) $identity->external_tenant_id = $validated['external_tenant_id'];
        if (!empty($validated['password_hash'])) $identity->password = $validated['password_hash'];
        if (!empty($validated['quick_pin_hash'])) $identity->quick_pin_hash = $validated['quick_pin_hash'];
        if (!empty($validated['google_id'])) $identity->google_id = $validated['google_id'];
        if (!empty($validated['status'])) $identity->status = $validated['status'];
        $identity->save();

        return response()->json([
            'success' => true,
            'identity' => $this->formatIdentity($identity),
            'apps' => $this->buildAppMatrix($identity),
        ]);
    }
}
