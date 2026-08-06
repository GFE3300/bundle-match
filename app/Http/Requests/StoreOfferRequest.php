<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_id' => ['required', 'integer', 'exists:plans,id'],
            'device_id' => ['required', 'integer', 'exists:devices,id'],
            'upfront_cost_cents' => ['required', 'integer', 'min:0'],
            'device_discount_cents' => ['required', 'integer', 'min:0'],
        ];
    }
}
