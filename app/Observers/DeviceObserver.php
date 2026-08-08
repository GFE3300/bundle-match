<?php

namespace App\Observers;

use App\Models\Device;
use Illuminate\Support\Facades\Cache;

class DeviceObserver
{
    /**
     * Handle the Device "created" event.
     */
    public function created(Device $device): void
    {
        $this->invalidateComparisonCache();
    }

    /**
     * Handle the Device "updated" event.
     */
    public function updated(Device $device): void
    {
        if ($device->wasChanged([
            'brand',
            'condition',
            'retail_price_cents',
        ])) {
            $this->invalidateComparisonCache();
        }
    }

    /**
     * Handle the Device "deleted" event.
     */
    public function deleted(Device $device): void
    {
        $this->invalidateComparisonCache();
    }

    private function invalidateComparisonCache(): void
    {
        Cache::tags(['bundle-comparisons'])->flush();
    }
}
