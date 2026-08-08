<?php

namespace App\Providers;

use App\Models\Device;
use App\Models\Offer;
use App\Models\Plan;
use App\Observers\DeviceObserver;
use App\Observers\OfferObserver;
use App\Observers\PlanObserver;
use Illuminate\Support\ServiceProvider;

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
        Offer::observe(OfferObserver::class);
        Plan::observe(PlanObserver::class);
        Device::observe(DeviceObserver::class);
    }
}
