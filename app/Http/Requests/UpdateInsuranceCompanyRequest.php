<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInsuranceCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('insurance_company');

        return [
            'code'      => ['sometimes', 'string', 'max:20', "unique:insurance_companies,code,{$id}"],
            'name'      => ['sometimes', 'string', 'max:200'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
