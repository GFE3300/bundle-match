<?php

namespace App\Observers;

use App\Models\Plan;
use Illuminate\Support\Facades\Cache;

class PlanObserver
{
    /**
     * Handle the Plan "created" event.
     */
    public function created(Plan $plan): void
    {
        $this->invalidateComparisonCache();
    }

    /**
     * Handle the Plan "updated" event.
     */
    public function updated(Plan $plan): void
    {
        if ($plan->wasChanged([
            'carrier_id',
            'monthly_price_cents',
            'data_gb',
            'contract_months',
        ])) {
            $this->invalidateComparisonCache();
        }
    }

    /**
     * Handle the Plan "deleted" event.
     */
    public function deleted(Plan $plan): void
    {
        $this->invalidateComparisonCache();
    }

    private function invalidateComparisonCache(): void
    {
        Cache::tags(['bundle-comparisons'])->flush();
    }
}
