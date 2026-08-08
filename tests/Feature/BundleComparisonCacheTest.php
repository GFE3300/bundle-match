<?php

namespace Tests\Feature;

use App\Cache\BundleComparisonCacheKey;
use App\Models\Device;
use App\Models\Offer;
use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BundleComparisonCacheTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Clear redis cache before each test
        Cache::flush();
    }

    public function test_comparison_cache_key_is_normalized()
    {
        $key1 = BundleComparisonCacheKey::generate([
            'brand' => 'Apple',
            'min_data_gb' => 10,
            'page' => 1,
        ]);

        $key2 = BundleComparisonCacheKey::generate([
            'page' => 1,
            'min_data_gb' => 10,
            'brand' => 'Apple',
            'empty_param' => null, // Should be filtered out
            'another_empty' => '', // Should be filtered out
        ]);

        $this->assertEquals($key1, $key2);

        $key3 = BundleComparisonCacheKey::generate([
            'brand' => 'Apple',
            'min_data_gb' => 10,
            'page' => 2,
        ]);

        $this->assertNotEquals($key1, $key3);
    }

    public function test_comparison_request_caches_results_and_prevents_subsequent_db_queries()
    {
        Offer::factory(3)->create(['calculated_total_cents' => 1000]);

        DB::enableQueryLog();

        // First request: Cache Miss
        $response1 = $this->getJson('/api/bundles?brand=Apple');
        $response1->assertStatus(200);

        $queriesMiss = count(DB::getQueryLog());
        $this->assertGreaterThan(0, $queriesMiss);

        DB::flushQueryLog();

        // Second request: Cache Hit
        $response2 = $this->getJson('/api/bundles?brand=Apple');
        $response2->assertStatus(200);

        $queriesHit = count(DB::getQueryLog());

        // Assert no new queries were executed for the hit
        $this->assertEquals(0, $queriesHit);

        // Verify JSON response is identical
        $this->assertEquals($response1->json(), $response2->json());
    }

    public function test_pagination_parameters_create_separate_caches()
    {
        $plan = Plan::factory()->create();
        Offer::factory(25)->create(['plan_id' => $plan->id, 'calculated_total_cents' => 1000]);

        $this->getJson('/api/bundles?page=1')->assertStatus(200);

        DB::enableQueryLog();
        $this->getJson('/api/bundles?page=2')->assertStatus(200);
        $queries = count(DB::getQueryLog());

        // Assert queries were executed because page 2 is not cached yet
        $this->assertGreaterThan(0, $queries);
    }

    public function test_offer_updates_invalidate_cache()
    {
        $offer = Offer::factory()->create(['calculated_total_cents' => 1000]);

        // Cache miss
        $this->getJson('/api/bundles')->assertStatus(200);

        // Update the offer
        $offer->update(['calculated_total_cents' => 5000]);

        DB::enableQueryLog();
        // Should be a cache miss again because it was invalidated
        $response = $this->getJson('/api/bundles')->assertStatus(200);

        $this->assertGreaterThan(0, count(DB::getQueryLog()));

        // Check that the new value is actually reflected
        $this->assertEquals(5000, $response->json('data.0.calculated_total_cents'));
    }

    public function test_device_updates_invalidate_cache()
    {
        $device = Device::factory()->create();
        Offer::factory()->create(['device_id' => $device->id, 'calculated_total_cents' => 1000]);

        // Cache miss
        $this->getJson('/api/bundles')->assertStatus(200);

        // Update device brand
        $device->update(['brand' => 'NewBrand']);

        DB::enableQueryLog();
        // Cache miss
        $this->getJson('/api/bundles')->assertStatus(200);
        $this->assertGreaterThan(0, count(DB::getQueryLog()));
    }

    public function test_plan_updates_invalidate_cache()
    {
        $plan = Plan::factory()->create();
        Offer::factory()->create(['plan_id' => $plan->id, 'calculated_total_cents' => 1000]);

        // Cache miss
        $this->getJson('/api/bundles')->assertStatus(200);

        // Update plan data
        $plan->update(['data_gb' => 100]);

        DB::enableQueryLog();
        // Cache miss
        $this->getJson('/api/bundles')->assertStatus(200);
        $this->assertGreaterThan(0, count(DB::getQueryLog()));
    }
}
