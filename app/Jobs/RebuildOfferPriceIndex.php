<?php

namespace App\Jobs;

use App\Models\Offer;
use App\Services\BundlePricingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RebuildOfferPriceIndex implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * Calculate the number of seconds to wait before retrying the job.
     *
     * @return array<int, int>
     */
    public function backoff(): array
    {
        // 10 seconds, then 30 seconds, then 60 seconds
        return [10, 30, 60];
    }

    /**
     * Execute the job.
     */
    public function handle(BundlePricingService $pricingService): void
    {
        Log::info('Starting RebuildOfferPriceIndex job.');

        // Chunk through all offers to prevent memory exhaustion
        Offer::with(['device', 'plan'])->chunkById(100, function ($offers) use ($pricingService) {
            foreach ($offers as $offer) {
                // Ensure the exact absolute price is calculated and updated
                // The pricing service invalidates old caches and updates calculated_total_cents on the model

                $pricingService->invalidateCostCache($offer);
                $pricingService->calculateTotalCost($offer);
            }
        });

        Log::info('Finished RebuildOfferPriceIndex job.');
    }
}
