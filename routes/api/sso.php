<?php

use App\Http\Controllers\Api\SSO\CentralSsoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SUB-SYSTEM: ANMARI CENTRAL SSO HUB (/api/v1/sso)
|--------------------------------------------------------------------------
| Master Identity Provider for all AnMari Technologies apps:
|   - AnMari Retail POS (anmaripos://sso)
|   - AnMari Resto & Café POS (anmariresto://sso)
|   - AnMari POS Desktop (anmaridesktop://sso)
|   - AnMari Cloud Web + Future Systems
*/

Route::prefix('sso')->name('central-sso.')->group(function () {
    Route::middleware('throttle:20,1')->group(function () {
        Route::post('/login', [CentralSsoController::class, 'login'])->name('login');
        Route::post('/pin-login', [CentralSsoController::class, 'pinLogin'])->name('pin-login');
        Route::post('/exchange', [CentralSsoController::class, 'exchangeHandoff'])->name('exchange');
    });

    Route::get('/me', [CentralSsoController::class, 'me'])->name('me');
    Route::get('/apps', [CentralSsoController::class, 'apps'])->name('apps');
    Route::post('/pin', [CentralSsoController::class, 'setQuickPin'])->name('pin.set');
    Route::post('/handoff', [CentralSsoController::class, 'createHandoff'])->name('handoff');

    // Server-to-server identity sync from specific AnMari apps
    Route::post('/sync-identity', [CentralSsoController::class, 'syncIdentity'])->name('sync-identity');
});
