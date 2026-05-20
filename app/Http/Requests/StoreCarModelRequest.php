<?php

namespace App\Http\Requests;

use App\Enums\InsuranceClassEnum;
use App\Enums\RepairTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreCarModelRequest extends FormRequest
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
            'model_name'           => ['required', 'string', 'max:200'],
        ];
    }
}
