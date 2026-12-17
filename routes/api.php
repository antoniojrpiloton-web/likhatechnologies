<?php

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
    // SUB-SYSTEM: ANMARI CENTRAL SSO HUB (/api/v1/sso)
    // Folder: routes/api/sso.php | Controller: Api/SSO/CentralSsoController
    // =========================================================================
    require __DIR__ . '/api/sso.php';
});
