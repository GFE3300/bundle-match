<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_id' => ['sometimes', 'required', 'integer', 'exists:plans,id'],
            'device_id' => ['sometimes', 'required', 'integer', 'exists:devices,id'],
            'upfront_cost_cents' => ['sometimes', 'required', 'integer', 'min:0'],
            'device_discount_cents' => ['sometimes', 'required', 'integer', 'min:0'],
        ];
    }
}
