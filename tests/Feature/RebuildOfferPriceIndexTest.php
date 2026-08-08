<?php

namespace Tests\Feature;

use App\Jobs\RebuildOfferPriceIndex;
use App\Models\Offer;
use App\Services\BundlePricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RebuildOfferPriceIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_recalculates_offer_totals()
    {
        $offer = Offer::factory()->create([
            'calculated_total_cents' => null,
            'upfront_cost_cents' => 1000,
            'device_discount_cents' => 0,
        ]);

        $this->assertNull($offer->calculated_total_cents);

        $job = new RebuildOfferPriceIndex;
        $job->handle(new BundlePricingService);

        $offer->refresh();

        $this->assertNotNull($offer->calculated_total_cents);
        $this->assertGreaterThan(0, $offer->calculated_total_cents);
    }

    public function test_job_is_idempotent()
    {
        $offer = Offer::factory()->create([
            'calculated_total_cents' => 500, // Pre-existing value
        ]);

        $job = new RebuildOfferPriceIndex;
        $pricingService = new BundlePricingService;

        // Run once
        $job->handle($pricingService);
        $offer->refresh();
        $firstCalculatedTotal = $offer->calculated_total_cents;
        $totalOffersFirstRun = Offer::count();

        // Run twice
        $job->handle($pricingService);
        $offer->refresh();
        $secondCalculatedTotal = $offer->calculated_total_cents;
        $totalOffersSecondRun = Offer::count();

        // Assert idempotency: the output must be identical and no new rows created
        $this->assertEquals($firstCalculatedTotal, $secondCalculatedTotal);
        $this->assertEquals($totalOffersFirstRun, $totalOffersSecondRun);
    }
}
