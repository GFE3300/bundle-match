<?php

namespace Database\Factories;

use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Device>
 */
class DeviceFactory extends Factory
{
    private const DEVICES = [
        ['brand' => 'Apple', 'model' => 'iPhone 15', 'storage_gb' => 128, 'retail_price_cents' => 94900],
        ['brand' => 'Apple', 'model' => 'iPhone 15', 'storage_gb' => 256, 'retail_price_cents' => 106900],
        ['brand' => 'Apple', 'model' => 'iPhone 15 Pro', 'storage_gb' => 128, 'retail_price_cents' => 119900],
        ['brand' => 'Apple', 'model' => 'iPhone 15 Pro', 'storage_gb' => 256, 'retail_price_cents' => 131900],
        ['brand' => 'Apple', 'model' => 'iPhone 15 Pro Max', 'storage_gb' => 256, 'retail_price_cents' => 145900],
        ['brand' => 'Samsung', 'model' => 'Galaxy S24', 'storage_gb' => 128, 'retail_price_cents' => 84900],
        ['brand' => 'Samsung', 'model' => 'Galaxy S24', 'storage_gb' => 256, 'retail_price_cents' => 90900],
        ['brand' => 'Samsung', 'model' => 'Galaxy S24 Ultra', 'storage_gb' => 256, 'retail_price_cents' => 135900],
        ['brand' => 'Samsung', 'model' => 'Galaxy S24 Ultra', 'storage_gb' => 512, 'retail_price_cents' => 147900],
        ['brand' => 'Samsung', 'model' => 'Galaxy A55', 'storage_gb' => 128, 'retail_price_cents' => 44900],
        ['brand' => 'Google', 'model' => 'Pixel 8', 'storage_gb' => 128, 'retail_price_cents' => 69900],
        ['brand' => 'Google', 'model' => 'Pixel 8 Pro', 'storage_gb' => 128, 'retail_price_cents' => 99900],
        ['brand' => 'OnePlus', 'model' => '12', 'storage_gb' => 256, 'retail_price_cents' => 89900],
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $device = fake()->randomElement(self::DEVICES);

        return [
            'brand' => $device['brand'],
            'model' => $device['model'],
            'storage_gb' => $device['storage_gb'],
            'condition' => fake()->randomElement(['new', 'refurbished']),
            'retail_price_cents' => $device['retail_price_cents'],
        ];
    }
}
