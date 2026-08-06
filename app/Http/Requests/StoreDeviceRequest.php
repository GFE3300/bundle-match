<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'storage_gb' => ['required', 'integer', 'min:1'],
            'condition' => ['required', 'string', Rule::in(['new', 'refurbished'])],
            'retail_price_cents' => ['required', 'integer', 'min:0'],
        ];
    }
}
