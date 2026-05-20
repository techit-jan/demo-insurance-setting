<?php

namespace App\Models;

use App\Enums\InsuranceClassEnum;
use App\Enums\RepairTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscountRule extends Model
{
    protected $fillable = [
        'insurance_company_id',
        'insurance_class',
        'repair_type',
        'car_model_id',
        'is_existing_customer',
        'discount_percentage',
        'is_active',
    ];

    protected $casts = [
        'insurance_class'      => InsuranceClassEnum::class,
        'repair_type'          => RepairTypeEnum::class,
        'is_existing_customer' => 'boolean',
        'is_active'            => 'boolean',
        'discount_percentage'  => 'decimal:2',
    ];

    public function insuranceCompany(): BelongsTo
    {
        return $this->belongsTo(InsuranceCompany::class);
    }

    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class);
    }
}
