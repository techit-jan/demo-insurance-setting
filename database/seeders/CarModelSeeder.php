<?php

namespace Database\Seeders;

use App\Models\CarModel;
use App\Models\InsuranceCompany;
use Illuminate\Database\Seeder;

class CarModelSeeder extends Seeder
{
    public function run(): void
    {
        $vri  = InsuranceCompany::where('code', 'VRI')->first();
        $axa  = InsuranceCompany::where('code', 'AXA')->first();
        $tkm  = InsuranceCompany::where('code', 'TKM')->first();
        $msig = InsuranceCompany::where('code', 'MSIG')->first();

        $models = [
            // Viriyah — VMI1, company repair
            [$vri->id,  'VMI1', 'company', 'Toyota Camry 2.5'],
            [$vri->id,  'VMI1', 'company', 'Honda Civic 1.5 Turbo'],
            [$vri->id,  'VMI1', 'dealer',  'Toyota Camry 2.5'],
            [$vri->id,  'VMI2', 'company', 'Toyota Yaris 1.2'],
            [$vri->id,  'VMI2', 'dealer',  'Honda Jazz 1.5'],
            // AXA — VMI2+, VMI3
            [$axa->id,  'VMI2+', 'company', 'Mazda 3 2.0'],
            [$axa->id,  'VMI2+', 'company', 'Mazda CX-5 2.5'],
            [$axa->id,  'VMI3',  'company', 'Honda HR-V 1.8'],
            [$axa->id,  'VMI3',  'dealer',  'Mazda 3 2.0'],
            // Tokio Marine — VMI3+
            [$tkm->id,  'VMI3+', 'company', 'Toyota Fortuner 2.4'],
            [$tkm->id,  'VMI3+', 'dealer',  'Toyota Fortuner 2.4'],
            [$tkm->id,  'VMI1',  'company', 'Isuzu D-Max 1.9'],
            // MSIG — various
            [$msig->id, 'VMI2',  'company', 'Nissan Almera 1.0 Turbo'],
            [$msig->id, 'VMI2',  'dealer',  'Nissan Almera 1.0 Turbo'],
            [$msig->id, 'VMI3',  'company', 'Mitsubishi Xpander 1.5'],
        ];

        foreach ($models as [$companyId, $class, $type, $name]) {
            CarModel::firstOrCreate(
                [
                    'insurance_company_id' => $companyId,
                    'insurance_class'      => $class,
                    'repair_type'          => $type,
                    'model_name'           => $name,
                ],
                ['is_active' => 1]
            );
        }
    }
}
