<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarModelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'model_name' => ['sometimes', 'string', 'max:200'],
            'is_active'  => ['sometimes', 'boolean'],
        ];
    }
}
