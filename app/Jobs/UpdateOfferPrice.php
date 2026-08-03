<?php

namespace App\Jobs;

use App\Models\Offer;
use App\Services\BundlePricingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateOfferPrice implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Offer $offer
    ) {}

    /**
     * Execute the job.
     */
    public function handle(BundlePricingService $pricingService): void
    {
        // Invalidate the old cache
        $pricingService->invalidateCostCache($this->offer);
        
        // Recalculate and cache the new price
        $pricingService->calculateTotalCost($this->offer);
    }
}
