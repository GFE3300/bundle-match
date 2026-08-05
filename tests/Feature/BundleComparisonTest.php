<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Device;
use App\Models\Offer;
use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BundleComparisonTest extends TestCase
{
    use RefreshDatabase;

    public function test_bundles_endpoint_returns_offers_sorted_by_price_by_default(): void
    {
        $offer1 = Offer::factory()->create(['calculated_total_cents' => 50000]);
        $offer2 = Offer::factory()->create(['calculated_total_cents' => 30000]);
        $offer3 = Offer::factory()->create(['calculated_total_cents' => 40000]);

        $response = $this->getJson('/api/bundles');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertCount(3, $data);
        $this->assertEquals($offer2->id, $data[0]['id']);
        $this->assertEquals($offer3->id, $data[1]['id']);
        $this->assertEquals($offer1->id, $data[2]['id']);
    }

    public function test_can_filter_bundles_by_device_and_carrier(): void
    {
        $device1 = Device::factory()->create();
        $carrier1 = Carrier::factory()->create();
        $plan1 = Plan::factory()->create(['carrier_id' => $carrier1->id]);
        
        $offer1 = Offer::factory()->create(['device_id' => $device1->id, 'plan_id' => $plan1->id, 'calculated_total_cents' => 1000]);
        Offer::factory()->create(['calculated_total_cents' => 2000]);

        $response = $this->getJson("/api/bundles?device_id={$device1->id}&carrier_id={$carrier1->id}");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $offer1->id);
    }

    public function test_can_filter_by_brand(): void
    {
        $appleDevice = Device::factory()->create(['brand' => 'Apple']);
        $samsungDevice = Device::factory()->create(['brand' => 'Samsung']);

        $appleOffer = Offer::factory()->create(['device_id' => $appleDevice->id, 'calculated_total_cents' => 1000]);
        Offer::factory()->create(['device_id' => $samsungDevice->id, 'calculated_total_cents' => 2000]);

        $response = $this->getJson("/api/bundles?brand=Apple");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $appleOffer->id);
    }

    public function test_can_filter_by_condition(): void
    {
        $newDevice = Device::factory()->create(['condition' => 'new']);
        $refurbDevice = Device::factory()->create(['condition' => 'refurbished']);

        Offer::factory()->create(['device_id' => $newDevice->id, 'calculated_total_cents' => 1000]);
        $refurbOffer = Offer::factory()->create(['device_id' => $refurbDevice->id, 'calculated_total_cents' => 2000]);

        $response = $this->getJson("/api/bundles?condition=refurbished");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $refurbOffer->id);
    }

    public function test_can_filter_by_min_data_gb(): void
    {
        $plan10gb = Plan::factory()->create(['data_gb' => 10]);
        $plan20gb = Plan::factory()->create(['data_gb' => 20]);

        Offer::factory()->create(['plan_id' => $plan10gb->id, 'calculated_total_cents' => 1000]);
        $offer20gb = Offer::factory()->create(['plan_id' => $plan20gb->id, 'calculated_total_cents' => 2000]);

        $response = $this->getJson("/api/bundles?min_data_gb=15");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $offer20gb->id);
    }

    public function test_can_filter_by_max_monthly_price_cents_including_boundary(): void
    {
        $plan15 = Plan::factory()->create(['monthly_price_cents' => 1500]);
        $plan20 = Plan::factory()->create(['monthly_price_cents' => 2000]);
        $plan25 = Plan::factory()->create(['monthly_price_cents' => 2500]);

        $offer15 = Offer::factory()->create(['plan_id' => $plan15->id, 'calculated_total_cents' => 1000]);
        $offer20 = Offer::factory()->create(['plan_id' => $plan20->id, 'calculated_total_cents' => 1000]);
        Offer::factory()->create(['plan_id' => $plan25->id, 'calculated_total_cents' => 1000]);

        $response = $this->getJson("/api/bundles?max_monthly_price_cents=2000");

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
            
        $ids = collect($response->json('data'))->pluck('id')->all();
        $this->assertContains($offer15->id, $ids);
        $this->assertContains($offer20->id, $ids);
    }

    public function test_can_filter_by_contract_months(): void
    {
        $plan12 = Plan::factory()->create(['contract_months' => 12]);
        $plan24 = Plan::factory()->create(['contract_months' => 24]);

        $offer12 = Offer::factory()->create(['plan_id' => $plan12->id, 'calculated_total_cents' => 1000]);
        Offer::factory()->create(['plan_id' => $plan24->id, 'calculated_total_cents' => 2000]);

        $response = $this->getJson("/api/bundles?contract_months=12");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $offer12->id);
    }

    public function test_can_combine_multiple_filters(): void
    {
        $device = Device::factory()->create(['brand' => 'Apple', 'condition' => 'new']);
        $plan = Plan::factory()->create(['data_gb' => 20, 'contract_months' => 24]);
        
        $match = Offer::factory()->create(['device_id' => $device->id, 'plan_id' => $plan->id, 'calculated_total_cents' => 1000]);
        
        // Mismatch on brand
        $device2 = Device::factory()->create(['brand' => 'Samsung', 'condition' => 'new']);
        Offer::factory()->create(['device_id' => $device2->id, 'plan_id' => $plan->id, 'calculated_total_cents' => 1000]);

        $response = $this->getJson("/api/bundles?brand=Apple&min_data_gb=15&contract_months=24");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $match->id);
    }

    public function test_sort_by_upfront_cost(): void
    {
        $offer1 = Offer::factory()->create(['upfront_cost_cents' => 30000, 'calculated_total_cents' => 1000]);
        $offer2 = Offer::factory()->create(['upfront_cost_cents' => 10000, 'calculated_total_cents' => 2000]);
        $offer3 = Offer::factory()->create(['upfront_cost_cents' => 20000, 'calculated_total_cents' => 3000]);

        $response = $this->getJson('/api/bundles?sort=upfront_cost');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertEquals($offer2->id, $data[0]['id']);
        $this->assertEquals($offer3->id, $data[1]['id']);
        $this->assertEquals($offer1->id, $data[2]['id']);
    }

    public function test_sort_by_monthly_price_desc(): void
    {
        $plan1 = Plan::factory()->create(['monthly_price_cents' => 1500]);
        $plan2 = Plan::factory()->create(['monthly_price_cents' => 3500]);
        $plan3 = Plan::factory()->create(['monthly_price_cents' => 2500]);

        $offer1 = Offer::factory()->create(['plan_id' => $plan1->id, 'calculated_total_cents' => 1000]);
        $offer2 = Offer::factory()->create(['plan_id' => $plan2->id, 'calculated_total_cents' => 1000]);
        $offer3 = Offer::factory()->create(['plan_id' => $plan3->id, 'calculated_total_cents' => 1000]);

        $response = $this->getJson('/api/bundles?sort=monthly_price&direction=desc');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertEquals($offer2->id, $data[0]['id']);
        $this->assertEquals($offer3->id, $data[1]['id']);
        $this->assertEquals($offer1->id, $data[2]['id']);
    }

    public function test_invalid_filter_values_return_422(): void
    {
        // Invalid condition string
        $response = $this->getJson('/api/bundles?condition=used');
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['condition']);

        // Negative monthly price
        $response = $this->getJson('/api/bundles?max_monthly_price_cents=-100');
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['max_monthly_price_cents']);
            
        // Invalid contract months
        $response = $this->getJson('/api/bundles?contract_months=0');
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['contract_months']);
    }

    public function test_invalid_sort_values_return_422(): void
    {
        $response = $this->getJson('/api/bundles?sort=brand');
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['sort']);

        $response = $this->getJson('/api/bundles?sort=total_cost&direction=sideways');
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['direction']);
    }

    public function test_empty_result_returns_valid_paginated_response(): void
    {
        Offer::factory()->create(['calculated_total_cents' => 1000]);
        
        $response = $this->getJson('/api/bundles?brand=NonExistentBrand');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'links',
                'meta'
            ])
            ->assertJsonCount(0, 'data');
    }

    public function test_queries_do_not_suffer_from_n_plus_one(): void
    {
        Offer::factory(3)->create(['calculated_total_cents' => 1000]);

        // Using DB::getQueryLog() to verify eager loading
        \DB::enableQueryLog();
        
        $response = $this->getJson('/api/bundles');
        $response->assertStatus(200);

        $queryCount = count(\DB::getQueryLog());
        
        // 1 query for count (pagination)
        // 1 query for offers
        // 1 query for devices
        // 1 query for plans
        // 1 query for carriers
        // Max expected queries: 5 (ignoring some variance, just making sure it's not O(N))
        $this->assertLessThan(10, $queryCount);
    }
}
