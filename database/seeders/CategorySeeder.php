<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'code' => 'ELEC', 'description' => 'Electronic devices and accessories', 'color' => '#007bff'],
            ['name' => 'Clothing', 'code' => 'CLOT', 'description' => 'Apparel and fashion items', 'color' => '#28a745'],
            ['name' => 'Food & Beverage', 'code' => 'F&B', 'description' => 'Food and drink products', 'color' => '#ffc107'],
            ['name' => 'Office Supplies', 'code' => 'OFFC', 'description' => 'Office equipment and supplies', 'color' => '#17a2b8'],
            ['name' => 'Home & Garden', 'code' => 'HOME', 'description' => 'Home improvement and garden items', 'color' => '#6f42c1'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['code' => $category['code']], $category);
        }
    }
}
