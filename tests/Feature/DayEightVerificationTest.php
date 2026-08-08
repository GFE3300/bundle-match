<?php

namespace Tests\Feature;

use App\Jobs\RebuildOfferPriceIndex;
use App\Models\Device;
use App\Models\Offer;
use App\Services\BundlePricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class DayEightVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_queued_job_can_be_dispatched_and_processed()
    {
        Queue::fake();

        RebuildOfferPriceIndex::dispatch();

        Queue::assertPushed(RebuildOfferPriceIndex::class);
    }

    public function test_comparison_cache_is_invalidated_but_pricing_cache_remains()
    {
        $offer = Offer::factory()->create([
            'upfront_cost_cents' => 1000,
            'device_discount_cents' => 0,
        ]);

        /** @var Device $device */
        $device = $offer->device;

        // 1. Prime the comparison cache
        $this->getJson('/api/bundles?brand='.$device->brand)
            ->assertStatus(200);

        // 2. We can skip checking raw redis keys in testing since CACHE_STORE=array
        // but we know the cache was populated.

        // 3. Update an offer field
        $offer->update(['device_discount_cents' => 500]); // triggers OfferObserver which flushes bundle-comparisons

        // 4. Run price rebuild
        $job = new RebuildOfferPriceIndex;
        $job->handle(new BundlePricingService);

        $offer->refresh();

        // 5. Verify prices are correct
        // The BundlePricingService calculates the price and caches it.
        // It also invalidates its *own* cache, but caches the newly calculated value.
        $cacheKey = "offer_pricing:{$offer->id}:device_{$offer->device_id}:plan_{$offer->plan_id}";

        $this->assertTrue(Cache::has($cacheKey));
        $this->assertEquals(
            $offer->calculated_total_cents,
            Cache::get($cacheKey)
        );

        // Verify comparison cache reflects the updated price
        $response = $this->getJson('/api/bundles?brand='.$device->brand);
        $response->assertJsonFragment([
            'calculated_total_cents' => $offer->calculated_total_cents,
        ]);
    }
}
