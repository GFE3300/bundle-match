<?php

namespace App\Http\Resources;

use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Plan
 */
class PlanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'data_gb' => $this->data_gb,
            'minutes' => $this->minutes,
            'sms' => $this->sms,
            'monthly_price_cents' => $this->monthly_price_cents,
            'contract_months' => $this->contract_months,
            'carrier' => new CarrierResource($this->whenLoaded('carrier')),
        ];
    }
}
