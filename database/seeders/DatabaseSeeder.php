<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        \App\Models\Product::factory()->create([
            'name' => 'Producto test',
            'stock' => 5,
            'price' => 1000, // cents
            'image_url' => ''
        ]);

        // Categories
        \App\Models\Category::factory()->create([
            'name' => 'Alimentos'
        ]);
        // \App\Models\CategoryProduct::factory()->create([
        //     'product_id' => 1,
        //     'category_id' => 1,
        // ]);

        // brands
        \App\Models\Brand::factory()->create([
            'name' => 'Adidas'
        ]);
        \App\Models\BrandProduct::factory()->create([
            'product_id' => 1,
            'brand_id' => 1,
        ]);
    }
}
