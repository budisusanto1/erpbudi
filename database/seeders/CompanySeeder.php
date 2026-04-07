<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            [
                'name' => 'PT. Teknologi Maju Bersama',
                'code' => 'TMB001',
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'phone' => '+62-21-5551234',
                'email' => 'info@teknologimaju.com',
                'tax_id' => '01.123.456.789.000',
                'logo' => 'logos/tmb_logo.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'CV. Digital Indonesia',
                'code' => 'DI002',
                'address' => 'Jl. Gatot Subroto No. 45, Jakarta Selatan',
                'phone' => '+62-21-5555678',
                'email' => 'contact@digitalindo.com',
                'tax_id' => '02.234.567.890.000',
                'logo' => 'logos/di_logo.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'PT. Retail Solutions',
                'code' => 'RS003',
                'address' => 'Jl. MH Thamrin No. 789, Jakarta Pusat',
                'phone' => '+62-21-5559012',
                'email' => 'admin@retailsolutions.com',
                'tax_id' => '03.345.678.901.000',
                'logo' => 'logos/rs_logo.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'PT. Manufacturing Global',
                'code' => 'MG004',
                'address' => 'Kawasan Industri Jababeka, Cikarang',
                'phone' => '+62-21-5553456',
                'email' => 'info@manufacturingglobal.com',
                'tax_id' => '04.456.789.012.000',
                'logo' => 'logos/mg_logo.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'PT. Logistics Express',
                'code' => 'LE005',
                'address' => 'Jl. Pelabuhan Tanjung Priok No. 100, Jakarta Utara',
                'phone' => '+62-21-5557890',
                'email' => 'support@logisticsexpress.com',
                'tax_id' => '05.567.890.123.000',
                'logo' => 'logos/le_logo.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'CV. Creative Agency',
                'code' => 'CA006',
                'address' => 'Jl. Kemang Raya No. 67, Jakarta Selatan',
                'phone' => '+62-21-5552345',
                'email' => 'hello@creativeagency.com',
                'tax_id' => '06.678.901.234.000',
                'logo' => 'logos/ca_logo.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'PT. Food & Beverage Indonesia',
                'code' => 'FBI007',
                'address' => 'Jl. Pangeran Antasari No. 234, Jakarta Selatan',
                'phone' => '+62-21-5556789',
                'email' => 'info@foodbeverage.com',
                'tax_id' => '07.789.012.345.000',
                'logo' => 'logos/fbi_logo.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'PT. Construction Services',
                'code' => 'CS008',
                'address' => 'Jl. Gatot Subroto No. 567, Jakarta Pusat',
                'phone' => '+62-21-5558901',
                'email' => 'admin@constructionservices.com',
                'tax_id' => '08.890.123.456.000',
                'logo' => 'logos/cs_logo.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'PT. Education Technology',
                'code' => 'ET009',
                'address' => 'Jl. Prof. Dr. Satrio No. 890, Jakarta Selatan',
                'phone' => '+62-21-5551234',
                'email' => 'info@edutech.com',
                'tax_id' => '09.901.234.567.000',
                'logo' => 'logos/et_logo.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'PT. Healthcare Solutions',
                'code' => 'HS010',
                'address' => 'Jl. Rasuna Said No. 345, Jakarta Selatan',
                'phone' => '+62-21-5555678',
                'email' => 'contact@healthcaresolutions.com',
                'tax_id' => '10.012.345.678.000',
                'logo' => 'logos/hs_logo.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];
        
        foreach ($companies as $company) {
            \App\Models\Company::create($company);
        }
    }
}
