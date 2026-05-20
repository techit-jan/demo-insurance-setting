<?php

namespace App\Http\Requests;

use App\Enums\InsuranceClassEnum;
use App\Enums\RepairTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreDiscountRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'insurance_company_id' => ['required', 'integer', 'exists:insurance_companies,id'],
            'insurance_class'      => ['required', new Enum(InsuranceClassEnum::class)],
            'repair_type'          => ['required', new Enum(RepairTypeEnum::class)],
            'car_model_id'         => ['required', 'integer', 'exists:car_models,id'],
            'is_existing_customer' => ['required', 'boolean'],
            'discount_percentage'  => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
