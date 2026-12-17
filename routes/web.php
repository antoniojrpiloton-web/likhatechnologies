<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\IncidentController;
use App\Http\Controllers\Admin\InfrastructureController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\ReleaseController;
use App\Http\Controllers\Admin\SsoAccessController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

// Public Company Portal, Status Page & Software Downloads Hub
Route::get('/', [PublicPortalController::class, 'index'])->name('home');
Route::get('/downloads', [PublicPortalController::class, 'downloads'])->name('downloads.index');
Route::get('/downloads/{release}/file', [PublicPortalController::class, 'downloadFile'])->name('downloads.file');
Route::get('/systems/{slug}', [PublicPortalController::class, 'systemDetail'])->name('systems.public.show');
Route::post('/inquiry', [PublicPortalController::class, 'submitInquiry'])
    ->middleware('throttle:5,1')
    ->name('public.inquiry');

// Google Play Store & Legal Compliance Pages
Route::view('/privacy-policy', 'public.legal.privacy')->name('legal.privacy');
Route::view('/terms', 'public.legal.terms')->name('legal.terms');
Route::view('/support', 'public.legal.support')->name('legal.support');
Route::view('/account-deletion', 'public.legal.account-deletion')->name('legal.account-deletion');
Route::post('/account-deletion', [PublicPortalController::class, 'submitAccountDeletion'])
    ->middleware('throttle:5,1')
    ->name('legal.account-deletion.submit');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Overall Monitoring Command Center
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/check-all', [DashboardController::class, 'checkAll'])->name('check-all');

    // Managed Company Systems
    Route::get('/systems', [SystemController::class, 'index'])->name('systems.index');
    Route::post('/systems', [SystemController::class, 'store'])->name('systems.store');
    Route::get('/systems/{system}', [SystemController::class, 'show'])->name('systems.show');
    Route::put('/systems/{system}', [SystemController::class, 'update'])->name('systems.update');
    Route::delete('/systems/{system}', [SystemController::class, 'destroy'])->name('systems.destroy');
    Route::post('/systems/{system}/check', [SystemController::class, 'checkNow'])->name('systems.check');
    Route::post('/systems/{system}/rotate-key', [SystemController::class, 'rotateKey'])->name('systems.rotate-key');
    Route::get('/systems/{system}/sso', [SystemController::class, 'ssoJump'])->name('systems.sso');
    Route::get('/systems/{system}/live-transactions', [SystemController::class, 'liveTransactions'])->name('systems.live-transactions');

    // Software Releases (.exe, .apk, etc.)
    Route::get('/releases', [ReleaseController::class, 'index'])->name('releases.index');
    Route::post('/releases', [ReleaseController::class, 'store'])->name('releases.store');
    Route::patch('/releases/{release}', [ReleaseController::class, 'update'])->name('releases.update');
    Route::delete('/releases/{release}', [ReleaseController::class, 'destroy'])->name('releases.destroy');

    // Incidents & Error/Crash Logs
    Route::get('/incidents', [IncidentController::class, 'index'])->name('incidents.index');
    Route::post('/incidents', [IncidentController::class, 'store'])->name('incidents.store');
    Route::patch('/incidents/{incident}', [IncidentController::class, 'updateStatus'])->name('incidents.update');
    Route::patch('/errors/{errorLog}', [IncidentController::class, 'updateErrorStatus'])->name('errors.update');

    // Infrastructure: Cron Monitors, Backups & Alert Channels
    Route::get('/infrastructure', [InfrastructureController::class, 'index'])->name('infrastructure.index');
    Route::post('/crons', [InfrastructureController::class, 'storeCron'])->name('crons.store');
    Route::delete('/crons/{cron}', [InfrastructureController::class, 'destroyCron'])->name('crons.destroy');
    Route::post('/alerts', [InfrastructureController::class, 'storeAlert'])->name('alerts.store');
    Route::patch('/alerts/{channel}/toggle', [InfrastructureController::class, 'toggleAlert'])->name('alerts.toggle');
    Route::post('/alerts/{channel}/test', [InfrastructureController::class, 'testAlert'])->name('alerts.test');
    Route::delete('/alerts/{channel}', [InfrastructureController::class, 'destroyAlert'])->name('alerts.destroy');
    // Client Website Inquiries Inbox
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::patch('/inquiries/{inquiry}', [InquiryController::class, 'updateStatus'])->name('inquiries.update');
    Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

    // Central AnMari SSO & App Access Control (AnMari POS & AnMari Resto)
    Route::get('/sso', [SsoAccessController::class, 'index'])->name('sso.index');
    Route::post('/sso/stores/{tenantId}/toggle-app', [SsoAccessController::class, 'toggleStoreApp'])->name('sso.stores.toggle-app');
    Route::post('/sso/identities', [SsoAccessController::class, 'storeIdentity'])->name('sso.identities.store');
    Route::post('/sso/identities/{identity}/toggle-app', [SsoAccessController::class, 'toggleIdentityApp'])->name('sso.identities.toggle-app');
    Route::post('/sso/identities/{identity}/toggle-status', [SsoAccessController::class, 'toggleIdentityStatus'])->name('sso.identities.toggle-status');
    Route::delete('/sso/identities/{identity}', [SsoAccessController::class, 'destroyIdentity'])->name('sso.identities.destroy');
});
