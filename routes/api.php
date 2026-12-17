<?php

use App\Http\Controllers\Api\AdminMobileApiController;
use App\Http\Controllers\Api\TelemetryController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public status & app update endpoints
    Route::get('/status', [TelemetryController::class, 'publicStatus']);
    Route::get('/systems/{slug}/releases/latest', [TelemetryController::class, 'latestReleases']);

    // Dead-man's-switch cron heartbeat ping (token-authenticated via URL)
    Route::match(['get', 'post'], '/cron/{token}/ping', [TelemetryController::class, 'cronPing'])
        ->name('api.cron.ping');

    // System-authenticated telemetry ingestion (header: X-Likha-Key)
    Route::post('/telemetry/heartbeat', [TelemetryController::class, 'heartbeat']);
    Route::post('/telemetry/incident', [TelemetryController::class, 'reportIncident']);
    Route::post('/telemetry/error', [TelemetryController::class, 'reportError']);
    Route::post('/telemetry/backup', [TelemetryController::class, 'reportBackup']);

    // =========================================================================
    // SUB-SYSTEM: ANMARI COMMAND MOBILE ADMIN API (/api/v1/admin)
    // =========================================================================
    Route::prefix('admin')->group(function () {
        Route::post('/login', [AdminMobileApiController::class, 'login'])->middleware('throttle:15,1');
        Route::post('/exchange-pos-token', [AdminMobileApiController::class, 'exchangePosToken'])->middleware('throttle:20,1');
        Route::get('/me', [AdminMobileApiController::class, 'me']);
        Route::get('/overview', [AdminMobileApiController::class, 'overview']);
        Route::post('/systems/check-all', [AdminMobileApiController::class, 'checkAllSystems']);
        Route::get('/systems/{id}', [AdminMobileApiController::class, 'systemDetail']);
        Route::get('/systems/{id}/sso-url', [AdminMobileApiController::class, 'systemSsoUrl']);
        Route::post('/systems/{id}/check', [AdminMobileApiController::class, 'checkSystem']);
        Route::get('/incidents', [AdminMobileApiController::class, 'incidents']);
        Route::patch('/incidents/{id}', [AdminMobileApiController::class, 'updateIncident']);
        Route::patch('/errors/{id}', [AdminMobileApiController::class, 'updateError']);
        Route::get('/infrastructure', [AdminMobileApiController::class, 'infrastructure']);
        Route::get('/releases', [AdminMobileApiController::class, 'releases']);
        Route::get('/inquiries', [AdminMobileApiController::class, 'inquiries']);
        Route::patch('/inquiries/{id}', [AdminMobileApiController::class, 'updateInquiry']);
        Route::get('/sso', [AdminMobileApiController::class, 'ssoStores']);
        Route::post('/sso/stores/{tenantId}/toggle-app', [AdminMobileApiController::class, 'toggleStoreApp']);
    });

    // =========================================================================
    // SUB-SYSTEM: ANMARI CENTRAL SSO HUB (/api/v1/sso)
    // Folder: routes/api/sso.php | Controller: Api/SSO/CentralSsoController
    // =========================================================================
    require __DIR__ . '/api/sso.php';
});
