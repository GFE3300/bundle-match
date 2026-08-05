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

    public function test_bundles_endpoint_returns_offers_sorted_by_price(): void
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

    public function test_can_filter_bundles_by_device(): void
    {
        $device1 = Device::factory()->create();
        $device2 = Device::factory()->create();

        Offer::factory()->create(['device_id' => $device1->id, 'calculated_total_cents' => 1000]);
        Offer::factory()->create(['device_id' => $device2->id, 'calculated_total_cents' => 2000]);

        $response = $this->getJson("/api/bundles?device_id={$device1->id}");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.device.id', $device1->id);
    }

    public function test_can_filter_bundles_by_carrier(): void
    {
        $carrier1 = Carrier::factory()->create();
        $carrier2 = Carrier::factory()->create();

        $plan1 = Plan::factory()->create(['carrier_id' => $carrier1->id]);
        $plan2 = Plan::factory()->create(['carrier_id' => $carrier2->id]);

        Offer::factory()->create(['plan_id' => $plan1->id, 'calculated_total_cents' => 1000]);
        Offer::factory()->create(['plan_id' => $plan2->id, 'calculated_total_cents' => 2000]);

        $response = $this->getJson("/api/bundles?carrier_id={$carrier1->id}");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.plan.carrier.id', $carrier1->id);
    }
}
