<?php

use App\Http\Controllers\CarModelWebController;
use App\Http\Controllers\DiscountRuleWebController;
use App\Http\Controllers\InsuranceCompanyWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/insurance-companies'));

Route::get('/insurance-companies', [InsuranceCompanyWebController::class, 'index'])
    ->name('insurance-companies.index');

Route::get('/car-models', [CarModelWebController::class, 'index'])
    ->name('car-models.index');

Route::get('/discount-rules', [DiscountRuleWebController::class, 'index'])
    ->name('discount-rules.index');
