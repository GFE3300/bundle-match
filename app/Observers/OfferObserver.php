<?php

namespace App\Observers;

use App\Models\Offer;
use Illuminate\Support\Facades\Cache;

class OfferObserver
{
    /**
     * Handle the Offer "created" event.
     */
    public function created(Offer $offer): void
    {
        $this->invalidateComparisonCache();
    }

    /**
     * Handle the Offer "updated" event.
     */
    public function updated(Offer $offer): void
    {
        if ($offer->wasChanged([
            'device_id',
            'plan_id',
            'upfront_cost_cents',
            'device_discount_cents',
            'calculated_total_cents',
        ])) {
            $this->invalidateComparisonCache();
        }
    }

    /**
     * Handle the Offer "deleted" event.
     */
    public function deleted(Offer $offer): void
    {
        $this->invalidateComparisonCache();
    }

    private function invalidateComparisonCache(): void
    {
        Cache::tags(['bundle-comparisons'])->flush();
    }
}
