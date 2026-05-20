<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DiscountLookupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DiscountQueryController extends Controller
{
    public function __construct(private readonly DiscountLookupService $lookupService)
    {
    }

    public function query(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'company_id'           => ['required', 'integer', 'exists:insurance_companies,id'],
            'insurance_class'      => ['required', 'string', 'in:VMI1,VMI2,VMI2+,VMI3,VMI3+'],
            'repair_type'          => ['required', 'string', 'in:company,dealer'],
            'car_model_id'         => ['required', 'integer', 'exists:car_models,id'],
            'is_existing_customer' => ['required', 'boolean'],
        ]);

        $result = $this->lookupService->lookup(
            companyId:          (int) $validated['company_id'],
            insuranceClass:     $validated['insurance_class'],
            repairType:         $validated['repair_type'],
            carModelId:         (int) $validated['car_model_id'],
            isExistingCustomer: (bool) $validated['is_existing_customer'],
        );

        return response()->json([
            'success' => true,
            'data'    => $result,
        ]);
    }
}
