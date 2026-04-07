<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'code' => 'SUP001',
                'name' => 'PT. Maju Jaya Abadi',
                'contact_person' => 'Budi Santoso',
                'phone' => '021-5551234',
                'email' => 'info@majujaya.com',
                'address' => 'Jl. Industri Raya No. 123, Jakarta',
                'is_active' => true,
            ],
            [
                'code' => 'SUP002',
                'name' => 'CV. Sukses Makmur',
                'contact_person' => 'Siti Nurhaliza',
                'phone' => '021-5555678',
                'email' => 'contact@suksesmakmur.com',
                'address' => 'Jl. Pahlawan No. 45, Surabaya',
                'is_active' => true,
            ],
            [
                'code' => 'SUP003',
                'name' => 'PT. Teknologi Indonesia',
                'contact_person' => 'Ahmad Fauzi',
                'phone' => '021-5559012',
                'email' => 'sales@teknologiindo.com',
                'address' => 'Jl. Sudirman No. 789, Jakarta',
                'is_active' => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(['code' => $supplier['code']], $supplier);
        }
    }
}
