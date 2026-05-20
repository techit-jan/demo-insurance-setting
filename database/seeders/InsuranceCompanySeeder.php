<?php

namespace Database\Seeders;

use App\Models\InsuranceCompany;
use Illuminate\Database\Seeder;

class InsuranceCompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            ['code' => 'VRI',  'name' => 'Viriyah Insurance'],
            ['code' => 'AXA',  'name' => 'AXA Insurance'],
            ['code' => 'TKM',  'name' => 'Tokio Marine Insurance'],
            ['code' => 'MSIG', 'name' => 'MSIG Insurance'],
        ];

        foreach ($companies as $data) {
            InsuranceCompany::firstOrCreate(['code' => $data['code']], $data);
        }
    }
}
