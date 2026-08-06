<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePlanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'carrier_id' => ['required', 'exists:carriers,id'],
            'name' => ['required', 'string', 'max:255'],
            'data_allowance_mb' => ['required', 'integer', 'min:0'],
            'minutes_allowance' => ['required', 'integer', 'min:0'],
            'sms_allowance' => ['required', 'integer', 'min:0'],
            'monthly_price_cents' => ['required', 'integer', 'min:0'],
            'contract_duration_months' => ['required', 'integer', 'min:1'],
        ];
    }
}
