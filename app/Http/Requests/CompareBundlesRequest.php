<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CompareBundlesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // No auth needed for public catalog
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'brand' => ['nullable', 'string', 'max:50'],
            'condition' => ['nullable', 'string', 'in:new,refurbished'],
            'min_data_gb' => ['nullable', 'integer', 'min:0'],
            'max_monthly_price_cents' => ['nullable', 'integer', 'min:0'],
            'contract_months' => ['nullable', 'integer', 'min:1'],
            'device_id' => ['nullable', 'integer', 'exists:devices,id'],
            'carrier_id' => ['nullable', 'integer', 'exists:carriers,id'],

            // Safe sorting
            'sort' => ['nullable', 'string', 'in:total_cost,monthly_price,upfront_cost'],
            'direction' => ['nullable', 'string', 'in:asc,desc'],
        ];
    }
}
