<?php

namespace Database\Factories;

use App\Models\Carrier;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'carrier_id' => Carrier::factory(),
            'name' => fake()->randomElement([
                'Sim Only S', 'Sim Only M', 'Sim Only L', 'Sim Only XL',
                'Start', 'Basic', 'Plus', 'Premium', 'Unlimited',
            ]),
            'data_gb' => fake()->randomElement([5, 10, 15, 20, 30, 50, 100]),
            'minutes' => fake()->randomElement([100, 200, 300, 500, 0]),
            'sms' => fake()->randomElement([50, 100, 200, 0]),
            'monthly_price_cents' => fake()->numberBetween(1000, 6500),
            'contract_months' => fake()->randomElement([12, 24]),
        ];
    }
}
