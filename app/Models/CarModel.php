<?php

namespace App\Models;

use App\Enums\InsuranceClassEnum;
use App\Enums\RepairTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarModel extends Model
{
    protected $fillable = [
        'insurance_company_id',
        'insurance_class',
        'repair_type',
        'model_name',
        'is_active',
    ];

    protected $casts = [
        'insurance_class' => InsuranceClassEnum::class,
        'repair_type'     => RepairTypeEnum::class,
        'is_active'       => 'boolean',
    ];

    public function insuranceCompany(): BelongsTo
    {
        return $this->belongsTo(InsuranceCompany::class);
    }

    public function discountRules(): HasMany
    {
        return $this->hasMany(DiscountRule::class);
    }
}
