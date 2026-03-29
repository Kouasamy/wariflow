<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Cashier;
use App\Models\Tenant;
use App\Models\Quote;
use App\Models\Invoice;
use App\Observers\TenantObserver;
use App\Observers\QuoteObserver;
use App\Observers\InvoiceObserver;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Cashier::useCustomerModel(Tenant::class);
        Tenant::observe(TenantObserver::class);
        Quote::observe(QuoteObserver::class);
        Invoice::observe(InvoiceObserver::class);

        Livewire::setUpdateRoute(function ($handle) {
            return Route::post('/livewire/update', $handle)
                ->middleware(['universal', 'web']);
        });
    }
}
