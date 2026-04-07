<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'PT. Maju Jaya', 'code' => 'CUST001', 'address' => 'Jakarta', 'phone' => '021-12345678', 'email' => 'info@majujaya.com'],
            ['name' => 'CV. Sukses Mandiri', 'code' => 'CUST002', 'address' => 'Surabaya', 'phone' => '031-87654321', 'email' => 'admin@suksesmandiri.com'],
            ['name' => 'UD. Berkah Sejahtera', 'code' => 'CUST003', 'address' => 'Bandung', 'phone' => '022-11223344', 'email' => 'contact@berkahsejahtera.com'],
        ];

        foreach ($customers as $customer) {
            Customer::firstOrCreate(['code' => $customer['code']], $customer);
        }
    }
}
