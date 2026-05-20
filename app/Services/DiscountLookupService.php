<?php

namespace App\Services;

use App\Models\DiscountRule;

class DiscountLookupService
{
    /**
     * Look up the discount percentage for a given combination.
     *
     * @return array{discount_percentage: float, matched: bool, rule_id: int|null}
     */
    public function lookup(
        int    $companyId,
        string $insuranceClass,
        string $repairType,
        int    $carModelId,
        bool   $isExistingCustomer
    ): array {
        $rule = DiscountRule::where('insurance_company_id', $companyId)
            ->where('insurance_class', $insuranceClass)
            ->where('repair_type', $repairType)
            ->where('car_model_id', $carModelId)
            ->where('is_existing_customer', $isExistingCustomer ? 1 : 0)
            ->where('is_active', 1)
            ->first();

        if ($rule === null) {
            return [
                'discount_percentage' => 0.0,
                'matched'             => false,
                'rule_id'             => null,
            ];
        }

        return [
            'discount_percentage' => (float) $rule->discount_percentage,
            'matched'             => true,
            'rule_id'             => $rule->id,
        ];
    }
}
