<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarModelRequest;
use App\Http\Requests\UpdateCarModelRequest;
use App\Models\CarModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarModelController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = CarModel::with('insuranceCompany')->orderBy('model_name');

        if ($request->filled('company_id')) {
            $query->where('insurance_company_id', $request->integer('company_id'));
        }

        if ($request->filled('insurance_class')) {
            $query->where('insurance_class', $request->string('insurance_class'));
        }

        if ($request->filled('repair_type')) {
            $query->where('repair_type', $request->string('repair_type'));
        }

        $models = $query->get();

        return response()->json([
            'success' => true,
            'data'    => $models,
        ]);
    }

    public function store(StoreCarModelRequest $request): JsonResponse
    {
        $data = $request->validated();

        $exists = CarModel::where('insurance_company_id', $data['insurance_company_id'])
            ->where('insurance_class', $data['insurance_class'])
            ->where('repair_type', $data['repair_type'])
            ->where('model_name', $data['model_name'])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'A car model with this combination already exists.',
            ], 409);
        }

        $carModel = CarModel::create($data);
        $carModel->load('insuranceCompany');

        return response()->json([
            'success' => true,
            'data'    => $carModel,
        ], 201);
    }

    public function update(UpdateCarModelRequest $request, CarModel $carModel): JsonResponse
    {
        $carModel->update($request->validated());

        return response()->json([
            'success' => true,
            'data'    => $carModel->fresh()->load('insuranceCompany'),
        ]);
    }

    public function destroy(CarModel $carModel): JsonResponse
    {
        $hasRules = $carModel->discountRules()->exists();

        if ($hasRules) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete car model: it is referenced by discount rules.',
            ], 409);
        }

        $carModel->delete();

        return response()->json([
            'success' => true,
            'message' => 'Car model deleted.',
        ]);
    }
}
