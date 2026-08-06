<?php

namespace App\Http\Resources;

use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Offer
 */
class OfferResource extends JsonResource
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
            'upfront_cost_cents' => $this->upfront_cost_cents,
            'device_discount_cents' => $this->device_discount_cents,
            'calculated_total_cents' => $this->calculated_total_cents,
            'device' => new DeviceResource($this->whenLoaded('device')),
            'plan' => new PlanResource($this->whenLoaded('plan')),
        ];
    }
}
