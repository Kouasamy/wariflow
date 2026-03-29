<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::get('/impersonate/{token}', function ($token) {
        return \Stancl\Tenancy\Features\UserImpersonation::makeResponse($token);
    })->name('tenant.impersonate');

    Route::get('/fix-trial', function() {
        $tenant = \tenant();
        $tenant->update(['trial_ends_at' => now()->addDays(30)]);
        return "Période d'essai activée pour 30 jours sur le compte " . $tenant->id . ". <a href='/app'>Retour au Dashboard</a>";
    })->middleware('web');

    Route::get('/invoices/{invoice}/pdf', [\App\Http\Controllers\PdfController::class, 'downloadInvoice'])->name('tenant.invoices.pdf');
    Route::get('/quotes/{quote}/pdf', [\App\Http\Controllers\PdfController::class, 'downloadQuote'])->name('tenant.quotes.pdf');
});
