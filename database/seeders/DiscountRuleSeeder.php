<?php

namespace Database\Seeders;

use App\Models\CarModel;
use App\Models\DiscountRule;
use App\Models\InsuranceCompany;
use Illuminate\Database\Seeder;

class DiscountRuleSeeder extends Seeder
{
    public function run(): void
    {
        // Build all rules from the seed car models
        $ruleSets = [
            // [company_code, class, repair_type, model_name, is_existing, discount]
            ['VRI', 'VMI1', 'company', 'Toyota Camry 2.5',     false, 5.00],
            ['VRI', 'VMI1', 'company', 'Toyota Camry 2.5',     true,  10.00],
            ['VRI', 'VMI1', 'company', 'Honda Civic 1.5 Turbo', false, 4.00],
            ['VRI', 'VMI1', 'company', 'Honda Civic 1.5 Turbo', true,  8.00],
            ['VRI', 'VMI1', 'dealer',  'Toyota Camry 2.5',     false, 3.00],
            ['VRI', 'VMI1', 'dealer',  'Toyota Camry 2.5',     true,  6.00],
            ['VRI', 'VMI2', 'company', 'Toyota Yaris 1.2',     false, 7.50],
            ['VRI', 'VMI2', 'company', 'Toyota Yaris 1.2',     true,  12.00],
            ['VRI', 'VMI2', 'dealer',  'Honda Jazz 1.5',       false, 5.00],
            ['VRI', 'VMI2', 'dealer',  'Honda Jazz 1.5',       true,  9.00],

            ['AXA', 'VMI2+', 'company', 'Mazda 3 2.0',         false, 6.00],
            ['AXA', 'VMI2+', 'company', 'Mazda 3 2.0',         true,  11.00],
            ['AXA', 'VMI2+', 'company', 'Mazda CX-5 2.5',      false, 5.50],
            ['AXA', 'VMI2+', 'company', 'Mazda CX-5 2.5',      true,  10.50],
            ['AXA', 'VMI3',  'company', 'Honda HR-V 1.8',      false, 8.00],
            ['AXA', 'VMI3',  'company', 'Honda HR-V 1.8',      true,  15.00],
            ['AXA', 'VMI3',  'dealer',  'Mazda 3 2.0',         false, 4.00],
            ['AXA', 'VMI3',  'dealer',  'Mazda 3 2.0',         true,  9.00],

            ['TKM', 'VMI3+', 'company', 'Toyota Fortuner 2.4', false, 7.00],
            ['TKM', 'VMI3+', 'company', 'Toyota Fortuner 2.4', true,  13.00],
            ['TKM', 'VMI3+', 'dealer',  'Toyota Fortuner 2.4', false, 5.00],
            ['TKM', 'VMI3+', 'dealer',  'Toyota Fortuner 2.4', true,  10.00],
            ['TKM', 'VMI1',  'company', 'Isuzu D-Max 1.9',     false, 4.50],
            ['TKM', 'VMI1',  'company', 'Isuzu D-Max 1.9',     true,  9.00],

            ['MSIG', 'VMI2',  'company', 'Nissan Almera 1.0 Turbo', false, 6.50],
            ['MSIG', 'VMI2',  'company', 'Nissan Almera 1.0 Turbo', true,  12.50],
            ['MSIG', 'VMI2',  'dealer',  'Nissan Almera 1.0 Turbo', false, 4.00],
            ['MSIG', 'VMI2',  'dealer',  'Nissan Almera 1.0 Turbo', true,  8.00],
            ['MSIG', 'VMI3',  'company', 'Mitsubishi Xpander 1.5',  false, 9.00],
            ['MSIG', 'VMI3',  'company', 'Mitsubishi Xpander 1.5',  true,  16.00],
        ];

        foreach ($ruleSets as [$code, $class, $type, $modelName, $isExisting, $discount]) {
            $company = InsuranceCompany::where('code', $code)->first();
            if (!$company) continue;

            $carModel = CarModel::where('insurance_company_id', $company->id)
                ->where('insurance_class', $class)
                ->where('repair_type', $type)
                ->where('model_name', $modelName)
                ->first();

            if (!$carModel) continue;

            DiscountRule::firstOrCreate(
                [
                    'insurance_company_id' => $company->id,
                    'insurance_class'      => $class,
                    'repair_type'          => $type,
                    'car_model_id'         => $carModel->id,
                    'is_existing_customer' => $isExisting ? 1 : 0,
                ],
                [
                    'discount_percentage' => $discount,
                    'is_active'           => 1,
                ]
            );
        }
    }
}
