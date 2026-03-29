<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;

class LarastockSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics',   'description' => 'Gadgets and electronic devices'],
            ['name' => 'Accessories',   'description' => 'Phone and laptop accessories'],
            ['name' => 'Networking',    'description' => 'Routers, switches, and cables'],
            ['name' => 'Audio',         'description' => 'Speakers, headphones, and microphones'],
            ['name' => 'Storage',       'description' => 'SSDs, hard drives, and flash storage'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], $cat);
        }

        $suppliers = [
            ['name' => 'NexaCore Distribution Bhd', 'contact_person' => 'Mr. Adrian Chen',   'email' => 'sales@nexacore-dist.com.my', 'phone' => '+60 3-7890 1234'],
            ['name' => 'TechWave Sdn Bhd',           'contact_person' => 'Ms. Priya Nair',    'email' => 'orders@techwave.my',          'phone' => '+60 3-2233 4455'],
            ['name' => 'GlobalParts HK Ltd',          'contact_person' => 'Mr. Jason Lim',    'email' => 'jlim@globalparts.hk',         'phone' => '+852 2345 6789'],
        ];

        foreach ($suppliers as $sup) {
            Supplier::firstOrCreate(['name' => $sup['name']], $sup);
        }

        $electronics = Category::where('name', 'Electronics')->first();
        $accessories = Category::where('name', 'Accessories')->first();
        $networking  = Category::where('name', 'Networking')->first();
        $audio       = Category::where('name', 'Audio')->first();
        $storage     = Category::where('name', 'Storage')->first();

        $nexa  = Supplier::where('name', 'NexaCore Distribution Bhd')->first();
        $tech  = Supplier::where('name', 'TechWave Sdn Bhd')->first();
        $globe = Supplier::where('name', 'GlobalParts HK Ltd')->first();

        $products = [
            ['name' => 'Anker 737 Power Bank',         'category_id' => $electronics->id, 'supplier_id' => $nexa->id,  'price' => 289.00, 'stock_quantity' => 40,  'low_stock_threshold' => 10],
            ['name' => 'USB-C to USB-C Cable 2m',      'category_id' => $accessories->id, 'supplier_id' => $tech->id,  'price' => 29.90,  'stock_quantity' => 8,   'low_stock_threshold' => 15],
            ['name' => 'TP-Link AX3000 WiFi Router',   'category_id' => $networking->id,  'supplier_id' => $globe->id, 'price' => 399.00, 'stock_quantity' => 0,   'low_stock_threshold' => 5],
            ['name' => 'Sony WH-1000XM5 Headphones',   'category_id' => $audio->id,       'supplier_id' => $nexa->id,  'price' => 1299.00,'stock_quantity' => 6,   'low_stock_threshold' => 5],
            ['name' => 'Samsung 970 EVO 1TB SSD',      'category_id' => $storage->id,     'supplier_id' => $tech->id,  'price' => 459.00, 'stock_quantity' => 3,   'low_stock_threshold' => 8],
            ['name' => 'Logitech MX Master 3S Mouse',  'category_id' => $accessories->id, 'supplier_id' => $globe->id, 'price' => 499.00, 'stock_quantity' => 22,  'low_stock_threshold' => 10],
            ['name' => 'Raspberry Pi 5 (8GB)',          'category_id' => $electronics->id, 'supplier_id' => $globe->id, 'price' => 329.00, 'stock_quantity' => 12,  'low_stock_threshold' => 5],
            ['name' => 'JBL Flip 6 Speaker',            'category_id' => $audio->id,       'supplier_id' => $tech->id,  'price' => 599.00, 'stock_quantity' => 4,   'low_stock_threshold' => 5],
        ];

        foreach ($products as $prod) {
            Product::firstOrCreate(
                ['name' => $prod['name']],
                array_merge($prod, ['sku' => Product::generateSku()])
            );
        }

        $this->command->info('LaraStock sample data seeded successfully!');
    }
}