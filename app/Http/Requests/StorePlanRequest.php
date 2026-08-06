<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'carrier_id' => ['required', 'integer', 'exists:carriers,id'],
            'name' => ['required', 'string', 'max:255'],
            'data_gb' => ['required', 'integer', 'min:0'],
            'minutes' => ['required', 'integer', 'min:0'],
            'sms' => ['required', 'integer', 'min:0'],
            'monthly_price_cents' => ['required', 'integer', 'min:0'],
        ];
    }
}
