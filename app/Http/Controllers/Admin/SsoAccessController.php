<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Api\SSO\CentralSsoController;
use App\Http\Controllers\Controller;
use App\Models\SSO\SsoAppAccess;
use App\Models\SSO\SsoIdentity;
use App\Models\SSO\SsoToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SsoAccessController extends Controller
{
    public function index(Request $request)
    {
        $registry = CentralSsoController::appRegistry();
        $tab = $request->string('tab', 'stores')->toString();
        if (!in_array($tab, ['stores', 'identities'], true)) {
            $tab = 'stores';
        }
        $search = trim($request->string('q')->toString());

        // 1. Live POS Subsystem Stores (likha_pos.pos_tenants + anmari_sso_app_access)
        $posConnected = false;
        $posError = null;
        $stores = collect();
        $storeRules = collect();

        try {
            $posDb = DB::connection('pos_subsystem');
            if (Schema::connection('pos_subsystem')->hasTable('pos_tenants')) {
                $posConnected = true;
                $storeQuery = $posDb->table('pos_tenants')
                    ->select('id', 'business_name', 'business_code', 'owner_name', 'email', 'phone', 'status', 'created_at')
                    ->whereNull('deleted_at')
                    ->orderByDesc('id');

                if ($search !== '') {
                    $storeQuery->where(function ($q) use ($search) {
                        $q->where('business_name', 'like', "%{$search}%")
                            ->orWhere('owner_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('business_code', 'like', "%{$search}%");
                    });
                }

                $stores = $storeQuery->limit(150)->get();

                if (Schema::connection('pos_subsystem')->hasTable('anmari_sso_app_access') && $stores->isNotEmpty()) {
                    $storeRules = $posDb->table('anmari_sso_app_access')
                        ->whereIn('tenant_id', $stores->pluck('id')->all())
                        ->get()
                        ->groupBy('tenant_id')
                        ->map(fn ($rows) => $rows->keyBy('app_key'));
                }
            }
        } catch (\Throwable $e) {
            $posError = $e->getMessage();
        }

        // 2. Central AnMari SSO Identities (likhatechnologies.anmari_sso_identities)
        $identityQuery = SsoIdentity::with('appAccess')->latest('id');
        if ($search !== '') {
            $identityQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%");
            });
        }
        $identities = $identityQuery->limit(150)->get();

        // Compute summary KPIs
        $storePosCount = 0;
        $storeRestoCount = 0;
        foreach ($stores as $st) {
            $rMap = $storeRules->get($st->id, collect());
            $posRule = $rMap->get('retail_pos');
            $restoRule = $rMap->get('resto_cafe');
            // retail_pos defaults enabled unless explicitly disabled; resto_cafe is strict opt-in
            $posEnabled = $posRule ? (bool) $posRule->is_enabled : true;
            $restoEnabled = $restoRule ? (bool) $restoRule->is_enabled : false;
            if ($posEnabled) {
                $storePosCount++;
            }
            if ($restoEnabled) {
                $storeRestoCount++;
            }
        }

        $stats = [
            'stores_total' => $stores->count(),
            'stores_pos' => $storePosCount,
            'stores_resto' => $storeRestoCount,
            'identities_total' => SsoIdentity::count(),
            'identities_active' => SsoIdentity::where('status', 'active')->count(),
            'identities_suspended' => SsoIdentity::where('status', '!=', 'active')->count(),
        ];

        return view('admin.sso.index', compact(
            'registry',
            'tab',
            'search',
            'posConnected',
            'posError',
            'stores',
            'storeRules',
            'identities',
            'stats'
        ));
    }

    /**
     * 1-Click Toggle App Access for a POS Store (likha_pos.anmari_sso_app_access).
     */
    public function toggleStoreApp(Request $request, int $tenantId)
    {
        $registry = CentralSsoController::appRegistry();
        $data = $request->validate([
            'app_key' => ['required', 'string', 'in:' . implode(',', array_keys($registry))],
            'is_enabled' => ['required', 'boolean'],
            'restriction_reason' => ['nullable', 'string', 'max:255'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $appKey = $data['app_key'];
        $enabled = (bool) $data['is_enabled'];
        $appName = $registry[$appKey]['name'];

        $posDb = DB::connection('pos_subsystem');
        $exists = $posDb->table('anmari_sso_app_access')
            ->where('tenant_id', $tenantId)
            ->where('app_key', $appKey)
            ->first();

        $payload = [
            'is_enabled' => $enabled ? 1 : 0,
            'restriction_reason' => $enabled ? null : ($data['restriction_reason'] ?? null),
            'expires_at' => !empty($data['expires_at']) ? $data['expires_at'] : null,
            'updated_at' => now(),
        ];

        if ($exists) {
            $posDb->table('anmari_sso_app_access')
                ->where('id', $exists->id)
                ->update($payload);
        } else {
            $posDb->table('anmari_sso_app_access')->insert(array_merge($payload, [
                'tenant_id' => $tenantId,
                'app_key' => $appKey,
                'created_at' => now(),
            ]));
        }

        // Also mirror to any Central SSO Identity linked to this external_tenant_id
        $linkedIdentities = SsoIdentity::where('external_tenant_id', $tenantId)->get();
        foreach ($linkedIdentities as $identity) {
            SsoAppAccess::updateOrCreate(
                ['identity_id' => $identity->id, 'app_key' => $appKey],
                [
                    'is_enabled' => $enabled,
                    'restriction_reason' => $payload['restriction_reason'],
                    'expires_at' => $payload['expires_at'],
                ]
            );
        }

        $stateLabel = $enabled ? 'ENABLED' : 'DISABLED';
        $msg = "Store #{$tenantId}: {$appName} is now {$stateLabel}.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    /**
     * Create a new Central AnMari SSO Identity.
     */
    public function storeIdentity(Request $request)
    {
        $registry = CentralSsoController::appRegistry();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:anmari_sso_identities,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'business_name' => ['nullable', 'string', 'max:150'],
            'external_tenant_id' => ['nullable', 'integer', 'min:1'],
            'password' => ['required', 'string', 'min:6'],
            'quick_pin' => ['nullable', 'digits:6'],
            'apps' => ['nullable', 'array'],
            'apps.*' => ['string', 'in:' . implode(',', array_keys($registry))],
        ]);

        $identity = SsoIdentity::create([
            'uuid' => (string) Str::uuid(),
            'name' => $data['name'],
            'email' => strtolower(trim($data['email'])),
            'phone' => $data['phone'] ?? null,
            'business_name' => $data['business_name'] ?? null,
            'external_tenant_id' => $data['external_tenant_id'] ?? null,
            'password' => Hash::make($data['password']),
            'quick_pin_hash' => !empty($data['quick_pin']) ? Hash::make($data['quick_pin']) : null,
            'status' => 'active',
        ]);

        $selectedApps = $data['apps'] ?? [];
        foreach (array_keys($registry) as $appKey) {
            $enabled = in_array($appKey, $selectedApps, true);
            SsoAppAccess::updateOrCreate(
                ['identity_id' => $identity->id, 'app_key' => $appKey],
                ['is_enabled' => $enabled]
            );
            if ($identity->external_tenant_id) {
                $this->syncStoreAccessQuietly((int) $identity->external_tenant_id, $appKey, $enabled, null, null);
            }
        }

        $msg = "Created AnMari SSO account for {$identity->name} ({$identity->email}).";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    /**
     * 1-Click Toggle App Access for a Central SSO Identity.
     */
    public function toggleIdentityApp(Request $request, SsoIdentity $identity)
    {
        $registry = CentralSsoController::appRegistry();
        $data = $request->validate([
            'app_key' => ['required', 'string', 'in:' . implode(',', array_keys($registry))],
            'is_enabled' => ['required', 'boolean'],
            'restriction_reason' => ['nullable', 'string', 'max:255'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $appKey = $data['app_key'];
        $enabled = (bool) $data['is_enabled'];
        $reason = $enabled ? null : ($data['restriction_reason'] ?? null);
        $expiresAt = !empty($data['expires_at']) ? $data['expires_at'] : null;

        SsoAppAccess::updateOrCreate(
            ['identity_id' => $identity->id, 'app_key' => $appKey],
            [
                'is_enabled' => $enabled,
                'restriction_reason' => $reason,
                'expires_at' => $expiresAt,
            ]
        );

        if ($identity->external_tenant_id) {
            $this->syncStoreAccessQuietly((int) $identity->external_tenant_id, $appKey, $enabled, $reason, $expiresAt);
        }

        $appName = $registry[$appKey]['name'];
        $stateLabel = $enabled ? 'ENABLED' : 'DISABLED';
        $msg = "{$identity->name}: {$appName} is now {$stateLabel}.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    /**
     * Suspend or Re-activate a Central SSO Identity (revokes active tokens on suspend).
     */
    public function toggleIdentityStatus(Request $request, SsoIdentity $identity)
    {
        $nextStatus = $identity->status === 'active' ? 'suspended' : 'active';
        $identity->update(['status' => $nextStatus]);

        if ($nextStatus !== 'active') {
            SsoToken::where('identity_id', $identity->id)
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);
        }

        $msg = "{$identity->name} is now " . strtoupper($nextStatus) . ($nextStatus !== 'active' ? ' (active SSO sessions revoked).' : '.');

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    /**
     * Delete a Central SSO Identity.
     */
    public function destroyIdentity(Request $request, SsoIdentity $identity)
    {
        $name = $identity->name;
        SsoToken::where('identity_id', $identity->id)->delete();
        SsoAppAccess::where('identity_id', $identity->id)->delete();
        $identity->delete();

        $msg = "Deleted AnMari SSO account: {$name}.";

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $msg, 'refresh' => true]);
        }

        return back()->with('status', $msg);
    }

    private function syncStoreAccessQuietly(int $tenantId, string $appKey, bool $enabled, ?string $reason, ?string $expiresAt): void
    {
        try {
            if (!Schema::connection('pos_subsystem')->hasTable('anmari_sso_app_access')) {
                return;
            }
            $posDb = DB::connection('pos_subsystem');
            $exists = $posDb->table('anmari_sso_app_access')
                ->where('tenant_id', $tenantId)
                ->where('app_key', $appKey)
                ->first();

            $payload = [
                'is_enabled' => $enabled ? 1 : 0,
                'restriction_reason' => $reason,
                'expires_at' => $expiresAt,
                'updated_at' => now(),
            ];

            if ($exists) {
                $posDb->table('anmari_sso_app_access')->where('id', $exists->id)->update($payload);
            } else {
                $posDb->table('anmari_sso_app_access')->insert(array_merge($payload, [
                    'tenant_id' => $tenantId,
                    'app_key' => $appKey,
                    'created_at' => now(),
                ]));
            }
        } catch (\Throwable) {
            // Non-blocking sync when POS subsystem DB is unreachable
        }
    }
}
