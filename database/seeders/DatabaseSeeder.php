<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 5 suppliers
        Supplier::factory(5)->create();
        
        // List of 20 preset fruits
        $fruits = [
            'Apple', 'Banana', 'Orange', 'Grape', 'Strawberry',
            'Blueberry', 'Raspberry', 'Blackberry', 'Cherry', 'Peach',
            'Pear', 'Plum', 'Kiwi', 'Mango', 'Pineapple',
            'Watermelon', 'Cantaloupe', 'Honeydew', 'Lemon', 'Lime'
        ];
        
        $suppliers = Supplier::all();
        
        // Create 20 products with fruit names
        foreach ($fruits as $fruit) {
            $product = Product::create([
                'name' => $fruit,
                'description' => "Fresh {$fruit} - high quality produce",
                'price' => rand(100, 500) / 100, // Random price between 1.00 and 5.00
                'supplier_id' => $suppliers->random()->id,
            ]);
            
            // Create inventory for each product
            Inventory::factory()->create([
                'product_id' => $product->id
            ]);
        }
    }
}