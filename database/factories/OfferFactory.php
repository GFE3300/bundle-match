<?php

namespace Database\Factories;

use App\Models\Device;
use App\Models\Offer;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Offer>
 */
class OfferFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'device_id' => Device::factory(),
            'plan_id' => Plan::factory(),
            'upfront_cost_cents' => fake()->randomElement([0, 4900, 9900, 14900, 19900, 24900]),
            'device_discount_cents' => fake()->numberBetween(0, 15000),
        ];
    }
}
