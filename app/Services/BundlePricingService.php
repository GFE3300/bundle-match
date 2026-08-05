<?php

namespace App\Services;

use App\Models\Offer;
use Illuminate\Support\Facades\Cache;

class BundlePricingService
{
    /**
     * Calculate and cache the total price for an offer over the contract period.
     * All calculations are in integer cents to prevent floating point issues.
     */
    public function calculateTotalCost(Offer $offer): int
    {
        // Deterministic cache key based on the models that form the offer.
        $cacheKey = "offer_pricing:{$offer->id}:device_{$offer->device_id}:plan_{$offer->plan_id}";

        return Cache::rememberForever($cacheKey, function () use ($offer) {
            /** @var \App\Models\Device $device */
            $device = $offer->device;
            /** @var \App\Models\Plan $plan */
            $plan = $offer->plan;

            $deviceCost = max(0, $offer->upfront_cost_cents - $offer->device_discount_cents);
            
            // Note: In real life, plan months are typically retrieved from a relation,
            // but our Plan model has contract_months so we use it directly.
            $planCost = $plan->monthly_price_cents * $plan->contract_months;
            
            $totalCost = $deviceCost + $planCost;

            // Also persist it to the database for easy filtering and sorting
            $offer->update(['calculated_total_cents' => $totalCost]);

            return $totalCost;
        });
    }

    /**
     * Invalidate the pricing cache for a specific offer.
     */
    public function invalidateCostCache(Offer $offer): void
    {
        $cacheKey = "offer_pricing:{$offer->id}:device_{$offer->device_id}:plan_{$offer->plan_id}";
        Cache::forget($cacheKey);
    }
}
