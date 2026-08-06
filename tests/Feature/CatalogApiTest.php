<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Device;
use App\Models\Offer;
use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_carriers_index_returns_carriers(): void
    {
        Carrier::factory(5)->create();

        $response = $this->getJson('/api/carriers');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'country_code'],
                ],
            ]);
    }

    public function test_can_fetch_single_carrier(): void
    {
        $carrier = Carrier::factory()->create();

        $response = $this->getJson("/api/carriers/{$carrier->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $carrier->id)
            ->assertJsonPath('data.name', $carrier->name);
    }

    public function test_devices_index_is_paginated(): void
    {
        Device::factory(25)->create();

        $response = $this->getJson('/api/devices');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'brand', 'model', 'storage_gb', 'condition', 'retail_price_cents'],
                ],
                'links',
                'meta',
            ])
            ->assertJsonCount(20, 'data');
    }

    public function test_plan_includes_carrier_when_eager_loaded(): void
    {
        $plan = Plan::factory()->create();

        $response = $this->getJson("/api/plans/{$plan->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'monthly_price_cents',
                    'carrier' => ['id', 'name'],
                ],
            ]);
    }

    public function test_offer_includes_device_and_plan_with_carrier(): void
    {
        $offer = Offer::factory()->create();

        $response = $this->getJson("/api/offers/{$offer->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'upfront_cost_cents',
                    'device' => ['id', 'brand'],
                    'plan' => [
                        'id',
                        'name',
                        'carrier' => ['id', 'name'],
                    ],
                ],
            ]);
    }

    public function test_missing_resource_returns_404(): void
    {
        $response = $this->getJson('/api/offers/9999');
        $response->assertStatus(404);
    }

    public function test_endpoints_are_read_only(): void
    {
        $response = $this->postJson('/api/devices', ['brand' => 'Apple']);
        $response->assertStatus(401); // Unauthorized for public access
    }
}
