<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePlanRequest extends FormRequest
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
            'carrier_id' => ['sometimes', 'required', 'exists:carriers,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'data_allowance_mb' => ['sometimes', 'required', 'integer', 'min:0'],
            'minutes_allowance' => ['sometimes', 'required', 'integer', 'min:0'],
            'sms_allowance' => ['sometimes', 'required', 'integer', 'min:0'],
            'monthly_price_cents' => ['sometimes', 'required', 'integer', 'min:0'],
            'contract_duration_months' => ['sometimes', 'required', 'integer', 'min:1'],
        ];
    }
}
