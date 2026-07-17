<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coffeeCategory = Category::where('name', 'Coffee')->first();
        $teaCategory = Category::where('name', 'Tea')->first();
        $snacksCategory = Category::where('name', 'Snacks')->first();
        $pastriesCategory = Category::where('name', 'Pastries')->first();

        $products = [
            // Coffee (6)
            ['name' => 'Espresso', 'price' => 25000, 'category_id' => $coffeeCategory->id],
            ['name' => 'Latte', 'price' => 37500, 'category_id' => $coffeeCategory->id],
            ['name' => 'Cappuccino', 'price' => 37500, 'category_id' => $coffeeCategory->id],
            ['name' => 'Americano', 'price' => 30000, 'category_id' => $coffeeCategory->id],
            ['name' => 'Mocha', 'price' => 42500, 'category_id' => $coffeeCategory->id],
            ['name' => 'Macchiato', 'price' => 35000, 'category_id' => $coffeeCategory->id],

            // Tea (5)
            ['name' => 'Green Tea', 'price' => 20000, 'category_id' => $teaCategory->id],
            ['name' => 'Black Tea', 'price' => 20000, 'category_id' => $teaCategory->id],
            ['name' => 'Chai Latte', 'price' => 40000, 'category_id' => $teaCategory->id],
            ['name' => 'Oolong Tea', 'price' => 22500, 'category_id' => $teaCategory->id],
            ['name' => 'Herbal Tea', 'price' => 22500, 'category_id' => $teaCategory->id],

            // Snacks (5)
            ['name' => 'Cookies', 'price' => 15000, 'category_id' => $snacksCategory->id],
            ['name' => 'Chips', 'price' => 17500, 'category_id' => $snacksCategory->id],
            ['name' => 'Pretzels', 'price' => 12500, 'category_id' => $snacksCategory->id],
            ['name' => 'Granola Bar', 'price' => 20000, 'category_id' => $snacksCategory->id],
            ['name' => 'Popcorn', 'price' => 25000, 'category_id' => $snacksCategory->id],

            // Pastries (4)
            ['name' => 'Croissant', 'price' => 22500, 'category_id' => $pastriesCategory->id],
            ['name' => 'Muffin', 'price' => 27500, 'category_id' => $pastriesCategory->id],
            ['name' => 'Scone', 'price' => 28500, 'category_id' => $pastriesCategory->id],
            ['name' => 'Danish', 'price' => 31500, 'category_id' => $pastriesCategory->id],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate($product);
        }
    }
}
