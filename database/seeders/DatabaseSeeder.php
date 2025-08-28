<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        \App\Models\Category::factory(5)->create();
        \App\Models\Brand::factory(6)->create();

        $categories = \App\Models\Category::all();
        $brands = \App\Models\Brand::all();

        \App\Models\Product::factory(30)->make()->each(function($product) use ($categories, $brands) {
            $product->category_id = $categories->random()->id;
            $product->brand_id = $brands->random()->id;
            $product->save();
        });
    }
}
