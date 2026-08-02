<?php

namespace Database\Seeders;

use App\Models\Carrier;
use App\Models\Device;
use App\Models\Offer;
use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $carriers = Carrier::factory(5)->create();

        // Each carrier gets 3-6 plans
        $plans = collect();
        foreach ($carriers as $carrier) {
            $carrierPlans = Plan::factory(fake()->numberBetween(3, 6))
                ->for($carrier)
                ->create();
            $plans = $plans->merge($carrierPlans);
        }

        $devices = Device::factory(15)->create();

        // Create offers: each device paired with a handful of random plans
        foreach ($devices as $device) {
            $selectedPlans = $plans->random(fake()->numberBetween(3, 8));
            foreach ($selectedPlans as $plan) {
                Offer::factory()
                    ->for($device)
                    ->for($plan)
                    ->create();
            }
        }
    }
}
