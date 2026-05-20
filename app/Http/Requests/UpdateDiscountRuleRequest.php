<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDiscountRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'discount_percentage' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'is_active'           => ['sometimes', 'boolean'],
        ];
    }
}
