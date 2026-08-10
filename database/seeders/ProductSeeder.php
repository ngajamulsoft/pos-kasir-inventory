<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('products')->truncate();

        $products = [
            [
                'name' => 'Orenji',
                'slug' => 'orenji',
                'description' => 'thaitea original',
                'category_id' => 1,
            ],
            [
                'name' => 'Gurin',
                'slug' => 'gurin',
                'description' => 'thaitea hijau',
                'category_id' => 1,
            ],
            [
                'name' => 'kebab sapi',
                'slug' => 'kebab-sapi',
                'description' => 'kebab sapi original',
                'category_id' => 2,
            ],
        ];

        foreach($products as $product ){
            \App\Models\Product::create([
                'name' => $product['name'],
                'slug' => $product['slug'],
                'description' => $product['description'],
                'category_id' => $product['category_id'],
                'created_at' => now(),
            ]);
        }

        Schema::enableForeignKeyConstraints();

    }
}
