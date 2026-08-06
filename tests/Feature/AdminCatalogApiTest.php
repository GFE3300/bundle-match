<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Device;
use App\Models\Offer;
use App\Models\Plan;
use App\Models\User;
use App\Services\BundlePricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCatalogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_receive_401_when_attempting_mutations()
    {
        $this->postJson('/api/carriers', ['name' => 'Guest Carrier'])->assertStatus(401);
        $this->putJson('/api/carriers/1', ['name' => 'Guest Update'])->assertStatus(401);
        $this->deleteJson('/api/carriers/1')->assertStatus(401);
    }

    public function test_non_admins_receive_403_forbidden()
    {
        $user = User::factory()->create(); // not admin
        $carrier = Carrier::factory()->create();

        $this->actingAs($user);

        $this->postJson('/api/carriers', [
            'name' => 'User Carrier',
            'country_code' => 'US',
        ])->assertStatus(403);

        $this->putJson("/api/carriers/{$carrier->id}", ['name' => 'User Update'])->assertStatus(403);
        $this->deleteJson("/api/carriers/{$carrier->id}")->assertStatus(403);
    }

    public function test_admins_successfully_create_update_delete()
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        // Create
        $response = $this->postJson('/api/carriers', [
            'name' => 'Admin Carrier',
            'country_code' => 'UK',
        ]);
        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Admin Carrier');

        $carrierId = $response->json('data.id');
        $this->assertDatabaseHas('carriers', ['id' => $carrierId, 'name' => 'Admin Carrier']);

        // Update
        $this->putJson("/api/carriers/{$carrierId}", [
            'name' => 'Updated Admin Carrier',
        ])->assertStatus(200);

        $this->assertDatabaseHas('carriers', ['id' => $carrierId, 'name' => 'Updated Admin Carrier']);

        // Delete
        $this->deleteJson("/api/carriers/{$carrierId}")->assertStatus(204);
        $this->assertDatabaseMissing('carriers', ['id' => $carrierId]);
    }

    public function test_validation_errors_return_422()
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        // Missing country_code
        $this->postJson('/api/carriers', [
            'name' => 'Incomplete Carrier',
        ])->assertStatus(422)
            ->assertJsonValidationErrors('country_code');
    }

    public function test_pricing_service_behaves_properly_during_offer_update()
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $device = Device::factory()->create();
        $plan = Plan::factory()->create([
            'monthly_price_cents' => 1000,
            'contract_months' => 24,
        ]); // Plan total = 24000

        // Create offer with 5000 upfront
        $offer = Offer::factory()->create([
            'device_id' => $device->id,
            'plan_id' => $plan->id,
            'upfront_cost_cents' => 5000,
            'device_discount_cents' => 0,
        ]);

        $service = app(BundlePricingService::class);
        $service->calculateTotalCost($offer);
        $this->assertEquals(29000, $offer->fresh()->calculated_total_cents);

        // Update offer via API to lower upfront cost
        $this->putJson("/api/offers/{$offer->id}", [
            'upfront_cost_cents' => 3000,
        ])->assertStatus(200);

        // Verify the database has the updated calculated total
        // new device cost = 3000, plan cost = 24000, total = 27000
        $this->assertEquals(27000, $offer->fresh()->calculated_total_cents);
    }
}
