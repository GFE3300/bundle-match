<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'carrier_id' => ['sometimes', 'required', 'integer', 'exists:carriers,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'data_gb' => ['sometimes', 'required', 'integer', 'min:0'],
            'minutes' => ['sometimes', 'required', 'integer', 'min:0'],
            'sms' => ['sometimes', 'required', 'integer', 'min:0'],
            'monthly_price_cents' => ['sometimes', 'required', 'integer', 'min:0'],
        ];
    }
}
