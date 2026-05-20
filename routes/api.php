<?php

use App\Http\Controllers\Api\CarModelController;
use App\Http\Controllers\Api\DiscountQueryController;
use App\Http\Controllers\Api\DiscountRuleController;
use App\Http\Controllers\Api\InsuranceCompanyController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Insurance Companies
    Route::get('/insurance-companies', [InsuranceCompanyController::class, 'index']);
    Route::post('/insurance-companies', [InsuranceCompanyController::class, 'store']);
    Route::put('/insurance-companies/{insurance_company}', [InsuranceCompanyController::class, 'update']);
    Route::delete('/insurance-companies/{insurance_company}', [InsuranceCompanyController::class, 'destroy']);

    // Car Models
    Route::get('/car-models', [CarModelController::class, 'index']);
    Route::post('/car-models', [CarModelController::class, 'store']);
    Route::put('/car-models/{car_model}', [CarModelController::class, 'update']);
    Route::delete('/car-models/{car_model}', [CarModelController::class, 'destroy']);

    // Discount Rules
    Route::get('/discount-rules', [DiscountRuleController::class, 'index']);
    Route::post('/discount-rules', [DiscountRuleController::class, 'store']);
    Route::put('/discount-rules/{discount_rule}', [DiscountRuleController::class, 'update']);
    Route::delete('/discount-rules/{discount_rule}', [DiscountRuleController::class, 'destroy']);

    // Discount Query
    Route::get('/discount/query', [DiscountQueryController::class, 'query']);
});
