<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id')->toArray();
        $suppliers = Supplier::pluck('id')->toArray();
        
        if (empty($categories)) {
            $categories = [1, 2, 3, 4, 5]; // Fallback jika categories kosong
        }
        
        if (empty($suppliers)) {
            $suppliers = [1, 2, 3, 4, 5]; // Fallback jika suppliers kosong
        }

        $products = [
            [
                'code' => 'PRD001',
                'name' => 'Laptop ASUS ROG Strix G15',
                'description' => 'Gaming laptop dengan Intel Core i7, RTX 4060, 16GB RAM, 512GB SSD',
                'category_id' => $categories[0] ?? 1,
                'supplier_id' => $suppliers[0] ?? 1,
                'price' => 15999000,
                'cost' => 14500000,
                'stock' => 25,
                'min_stock' => 5,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD002',
                'name' => 'Mouse Logitech MX Master 3S',
                'description' => 'Wireless mouse dengan 70 days battery life, silent clicks, dan ergonomic design',
                'category_id' => $categories[0] ?? 1,
                'supplier_id' => $suppliers[1] ?? 2,
                'price' => 1299000,
                'cost' => 990000,
                'stock' => 50,
                'min_stock' => 10,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD003',
                'name' => 'Keyboard Mechanical RGB',
                'description' => 'Mechanical keyboard dengan RGB backlight, blue switches, dan aluminum frame',
                'category_id' => $categories[0] ?? 1,
                'supplier_id' => $suppliers[2] ?? 3,
                'price' => 899000,
                'cost' => 650000,
                'stock' => 35,
                'min_stock' => 8,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD004',
                'name' => 'Monitor Samsung 27" 4K UHD',
                'description' => '4K UHD monitor dengan HDR10, 60Hz refresh rate, dan USB-C connectivity',
                'category_id' => $categories[0] ?? 1,
                'supplier_id' => $suppliers[3] ?? 4,
                'price' => 5499000,
                'cost' => 4500000,
                'stock' => 15,
                'min_stock' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD005',
                'name' => 'USB-C Hub 7-in-1',
                'description' => 'Multi-port USB-C hub dengan HDMI, USB 3.0, SD card reader, dan PD charging',
                'category_id' => $categories[0] ?? 1,
                'supplier_id' => $suppliers[4] ?? 5,
                'price' => 299000,
                'cost' => 199000,
                'stock' => 60,
                'min_stock' => 12,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD006',
                'name' => 'Webcam HD 1080p',
                'description' => 'Full HD webcam dengan auto-focus, noise reduction, dan wide-angle lens',
                'category_id' => $categories[1] ?? 2,
                'supplier_id' => $suppliers[0] ?? 1,
                'price' => 449000,
                'cost' => 350000,
                'stock' => 40,
                'min_stock' => 8,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD007',
                'name' => 'Headphone Bluetooth Noise Cancelling',
                'description' => 'Wireless headphones dengan active noise cancelling, 30-hour battery life',
                'category_id' => $categories[1] ?? 2,
                'supplier_id' => $suppliers[1] ?? 2,
                'price' => 1899000,
                'cost' => 1500000,
                'stock' => 20,
                'min_stock' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD008',
                'name' => 'External SSD 1TB USB-C',
                'description' => 'Portable SSD 1TB dengan USB-C, read speeds up to 1050MB/s',
                'category_id' => $categories[1] ?? 2,
                'supplier_id' => $suppliers[2] ?? 3,
                'price' => 1299000,
                'cost' => 990000,
                'stock' => 30,
                'min_stock' => 6,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD009',
                'name' => 'Wireless Charger 15W',
                'description' => 'Fast wireless charger 15W dengan Qi standard dan LED indicator',
                'category_id' => $categories[1] ?? 2,
                'supplier_id' => $suppliers[3] ?? 4,
                'price' => 199000,
                'cost' => 150000,
                'stock' => 45,
                'min_stock' => 9,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD010',
                'name' => 'Office Chair Ergonomic',
                'description' => 'Ergonomic office chair dengan lumbar support, adjustable armrests',
                'category_id' => $categories[2] ?? 3,
                'supplier_id' => $suppliers[4] ?? 5,
                'price' => 2499000,
                'cost' => 1999000,
                'stock' => 12,
                'min_stock' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD011',
                'name' => 'Standing Desk Electric',
                'description' => 'Electric standing desk dengan memory presets dan cable management',
                'category_id' => $categories[2] ?? 3,
                'supplier_id' => $suppliers[0] ?? 1,
                'price' => 3999000,
                'cost' => 3299000,
                'stock' => 8,
                'min_stock' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD012',
                'name' => 'Desk LED Lamp',
                'description' => 'LED desk lamp dengan adjustable brightness, color temperature, dan USB port',
                'category_id' => $categories[2] ?? 3,
                'supplier_id' => $suppliers[1] ?? 2,
                'price' => 349000,
                'cost' => 279000,
                'stock' => 55,
                'min_stock' => 11,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD013',
                'name' => 'Filing Cabinet 4-Drawer',
                'description' => 'Steel filing cabinet dengan 4 drawers, lockable, dan smooth glide',
                'category_id' => $categories[2] ?? 3,
                'supplier_id' => $suppliers[2] ?? 3,
                'price' => 899000,
                'cost' => 699000,
                'stock' => 18,
                'min_stock' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD014',
                'name' => 'Printer All-in-One WiFi',
                'description' => 'All-in-one printer dengan WiFi, automatic document feeder, duplex printing',
                'category_id' => $categories[3] ?? 4,
                'supplier_id' => $suppliers[3] ?? 4,
                'price' => 2299000,
                'cost' => 1899000,
                'stock' => 10,
                'min_stock' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD015',
                'name' => 'Paper A4 80gsm 500 sheets',
                'description' => 'Quality A4 paper 80gsm, 500 sheets per ream, bright white',
                'category_id' => $categories[3] ?? 4,
                'supplier_id' => $suppliers[4] ?? 5,
                'price' => 45000,
                'cost' => 35000,
                'stock' => 100,
                'min_stock' => 20,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD016',
                'name' => 'Toner Cartridge Black',
                'description' => 'Compatible black toner cartridge untuk laser printers, yield 2000 pages',
                'category_id' => $categories[3] ?? 4,
                'supplier_id' => $suppliers[0] ?? 1,
                'price' => 299000,
                'cost' => 229000,
                'stock' => 35,
                'min_stock' => 7,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD017',
                'name' => 'Binder Clips 100pcs',
                'description' => 'Metal binder clips, 100pcs per box, various sizes included',
                'category_id' => $categories[3] ?? 4,
                'supplier_id' => $suppliers[1] ?? 2,
                'price' => 25000,
                'cost' => 18000,
                'stock' => 80,
                'min_stock' => 16,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD018',
                'name' => 'Coffee Maker Automatic',
                'description' => 'Automatic coffee maker dengan grinder, programmable timer, thermal carafe',
                'category_id' => $categories[4] ?? 5,
                'supplier_id' => $suppliers[2] ?? 3,
                'price' => 1899000,
                'cost' => 1499000,
                'stock' => 14,
                'min_stock' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD019',
                'name' => 'Water Dispenser Hot & Cold',
                'description' => 'Water dispenser dengan hot and cold water, child safety lock',
                'category_id' => $categories[4] ?? 5,
                'supplier_id' => $suppliers[3] ?? 4,
                'price' => 1299000,
                'cost' => 999000,
                'stock' => 22,
                'min_stock' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PRD020',
                'name' => 'Microwave Oven 20L',
                'description' => '20L microwave oven dengan digital controls, defrost function',
                'category_id' => $categories[4] ?? 5,
                'supplier_id' => $suppliers[4] ?? 5,
                'price' => 899000,
                'cost' => 699000,
                'stock' => 16,
                'min_stock' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];
        
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
