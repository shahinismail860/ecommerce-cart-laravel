<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            ['name' => 'Laptop Pro 15', 'price' => 120000.00, 'stock' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Wireless Mouse', 'price' => 1500.00, 'stock' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mechanical Keyboard', 'price' => 4500.00, 'stock' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'USB-C Hub', 'price' => 2500.00, 'stock' => 0, 'created_at' => now(), 'updated_at' => now()], // Out of stock example
            ['name' => 'Noise Cancelling Headphones', 'price' => 25000.00, 'stock' => 15, 'created_at' => now(), 'updated_at' => now()],
            ['name' => '4K Monitor', 'price' => 35000.00, 'stock' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Desk Lamp LED', 'price' => 1200.00, 'stock' => 40, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gaming Chair', 'price' => 18000.00, 'stock' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Smartphone Fast Charger', 'price' => 800.00, 'stock' => 100, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'External SSD 1TB', 'price' => 8500.00, 'stock' => 20, 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        // You can also create random fake products
        // Product::factory(20)->create();
    }
}
