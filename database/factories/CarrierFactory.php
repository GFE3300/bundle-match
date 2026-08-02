<?php

namespace Database\Factories;

use App\Models\Carrier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Carrier>
 */
class CarrierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'KPN', 'T-Mobile', 'Vodafone', 'Tele2', 'Simpel',
                'Ben', 'Hollandsnieuwe', 'Lebara', 'Lycamobile', 'Youfone',
            ]),
            'country_code' => 'NL',
        ];
    }
}
