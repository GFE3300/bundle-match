<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Offer;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminCatalogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_cannot_create_carrier()
    {
        $response = $this->postJson('/api/carriers', [
            'name' => 'New Carrier',
            'country_code' => 'US',
        ]);

        $response->assertStatus(401);
    }

    public function test_non_admin_cannot_create_carrier()
    {
        Sanctum::actingAs(User::factory()->create(['is_admin' => false]));

        $response = $this->postJson('/api/carriers', [
            'name' => 'New Carrier',
            'country_code' => 'US',
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_create_carrier()
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $response = $this->postJson('/api/carriers', [
            'name' => 'New Carrier',
            'country_code' => 'US',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'New Carrier');

        $this->assertDatabaseHas('carriers', ['name' => 'New Carrier']);
    }

    public function test_admin_can_update_device()
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $device = Device::factory()->create(['brand' => 'Old Brand']);

        $response = $this->putJson("/api/devices/{$device->id}", [
            'brand' => 'New Brand',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.brand', 'New Brand');

        $this->assertDatabaseHas('devices', ['id' => $device->id, 'brand' => 'New Brand']);
    }

    public function test_admin_can_delete_plan()
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $plan = Plan::factory()->create();

        $response = $this->deleteJson("/api/plans/{$plan->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('plans', ['id' => $plan->id]);
    }

    public function test_offer_price_is_calculated_on_creation_and_ignores_client_input()
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $device = Device::factory()->create(['retail_price_cents' => 100000]); // 1000
        $plan = Plan::factory()->create(['monthly_price_cents' => 2000]); // 20 / month -> 480 total

        $response = $this->postJson('/api/offers', [
            'device_id' => $device->id,
            'plan_id' => $plan->id,
            'upfront_cost_cents' => 10000,
            'device_discount_cents' => 5000,
            'calculated_total_cents' => 10, // malicious client attempting to override
        ]);

        $response->assertStatus(201);

        // Expected total: (upfront - discount) + (monthly * 24) = (10000 - 5000) + (2000 * 24) = 53000

        $offer = Offer::first();
        $this->assertEquals(53000, $offer->calculated_total_cents);
        $this->assertNotEquals(10, $offer->calculated_total_cents);
    }

    public function test_updating_device_leaves_related_offers_stale_to_be_processed_in_background()
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        /** @var \App\Models\Offer $offer */
        $offer = Offer::factory()->create(['calculated_total_cents' => 50000]);
        
        /** @var \App\Models\Device $device */
        $device = $offer->device;

        // Ensure the current calculated total is set
        $this->assertEquals(50000, $offer->calculated_total_cents);

        // Update the device retail price
        $response = $this->putJson("/api/devices/{$device->id}", [
            'retail_price_cents' => 999999, // Big increase
        ]);

        $response->assertStatus(200);

        // The offer's calculated total should NOT have changed immediately.
        // It will be processed by a background job on Day 8.
        $offer->refresh();
        $this->assertEquals(50000, $offer->calculated_total_cents);
    }
}
