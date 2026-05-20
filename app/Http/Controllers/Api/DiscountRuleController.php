<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDiscountRuleRequest;
use App\Http\Requests\UpdateDiscountRuleRequest;
use App\Models\CarModel;
use App\Models\DiscountRule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiscountRuleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = DiscountRule::with(['insuranceCompany', 'carModel'])
            ->orderBy('insurance_company_id')
            ->orderBy('insurance_class')
            ->orderBy('repair_type');

        if ($request->filled('company_id')) {
            $query->where('insurance_company_id', $request->integer('company_id'));
        }

        if ($request->filled('insurance_class')) {
            $query->where('insurance_class', $request->string('insurance_class'));
        }

        if ($request->filled('repair_type')) {
            $query->where('repair_type', $request->string('repair_type'));
        }

        if ($request->filled('is_existing_customer')) {
            $query->where('is_existing_customer', $request->boolean('is_existing_customer') ? 1 : 0);
        }

        $rules = $query->get();

        return response()->json([
            'success' => true,
            'data'    => $rules,
        ]);
    }

    public function store(StoreDiscountRuleRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Validate car_model_id belongs to same company + class + repair_type
        $carModel = CarModel::find($data['car_model_id']);

        if (
            $carModel->insurance_company_id !== (int) $data['insurance_company_id']
            || $carModel->insurance_class->value !== $data['insurance_class']
            || $carModel->repair_type->value !== $data['repair_type']
        ) {
            return response()->json([
                'success' => false,
                'message' => 'The selected car model does not belong to the given company, insurance class, and repair type combination.',
            ], 422);
        }

        $exists = DiscountRule::where('insurance_company_id', $data['insurance_company_id'])
            ->where('insurance_class', $data['insurance_class'])
            ->where('repair_type', $data['repair_type'])
            ->where('car_model_id', $data['car_model_id'])
            ->where('is_existing_customer', $data['is_existing_customer'] ? 1 : 0)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'A discount rule for this exact combination already exists.',
            ], 409);
        }

        $rule = DiscountRule::create($data);
        $rule->load(['insuranceCompany', 'carModel']);

        return response()->json([
            'success' => true,
            'data'    => $rule,
        ], 201);
    }

    public function update(UpdateDiscountRuleRequest $request, DiscountRule $discountRule): JsonResponse
    {
        $discountRule->update($request->validated());

        return response()->json([
            'success' => true,
            'data'    => $discountRule->fresh()->load(['insuranceCompany', 'carModel']),
        ]);
    }

    public function destroy(DiscountRule $discountRule): JsonResponse
    {
        $discountRule->delete();

        return response()->json([
            'success' => true,
            'message' => 'Discount rule deleted.',
        ]);
    }
}
