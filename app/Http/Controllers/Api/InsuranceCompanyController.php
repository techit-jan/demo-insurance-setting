<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInsuranceCompanyRequest;
use App\Http\Requests\UpdateInsuranceCompanyRequest;
use App\Models\InsuranceCompany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InsuranceCompanyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = InsuranceCompany::query()->orderBy('name');

        if ($request->boolean('active_only')) {
            $query->where('is_active', 1);
        }

        $companies = $query->get();

        return response()->json([
            'success' => true,
            'data'    => $companies,
        ]);
    }

    public function store(StoreInsuranceCompanyRequest $request): JsonResponse
    {
        $company = InsuranceCompany::create($request->validated());

        return response()->json([
            'success' => true,
            'data'    => $company,
        ], 201);
    }

    public function update(UpdateInsuranceCompanyRequest $request, InsuranceCompany $insuranceCompany): JsonResponse
    {
        $insuranceCompany->update($request->validated());

        return response()->json([
            'success' => true,
            'data'    => $insuranceCompany->fresh(),
        ]);
    }

    public function destroy(InsuranceCompany $insuranceCompany): JsonResponse
    {
        $hasActiveRules = $insuranceCompany->discountRules()
            ->where('is_active', 1)
            ->exists();

        if ($hasActiveRules) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot deactivate company: it has active discount rules.',
            ], 409);
        }

        $insuranceCompany->update(['is_active' => 0]);

        return response()->json([
            'success' => true,
            'message' => 'Company deactivated.',
        ]);
    }
}
