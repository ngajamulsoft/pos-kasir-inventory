<?php

namespace Database\Seeders;

use App\Models\ProductDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class ProductDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('product_details')->truncate();
        $productDetails = [
            [
                'product_id' => 1,
                'variant_id' => 1,
                'harga_modal' => 4000,
                'harga_jual' => 8000,
            ],
            [
                'product_id' => 1,
                'variant_id' => 3,
                'harga_modal' => 6000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 2,
                'variant_id' => 1,
                'harga_modal' => 5000,
                'harga_jual' => 8000,
            ],
            [
                'product_id' => 2,
                'variant_id' => 3,
                'harga_modal' => 7000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 3,
                'variant_id' => 2,
                'harga_modal' => 8000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 3,
                'variant_id' => 2,
                'harga_modal' => 8000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 3,
                'variant_id' => 3,
                'harga_modal' => 9000,
                'harga_jual' => 14000,
            ],
            
        ];

        foreach ($productDetails as $detail) {
                ProductDetail::create([
                    'product_id' => $detail['product_id'],
                    'variant_id' => $detail['variant_id'],
                    'harga_modal' => $detail['harga_modal'],
                    'harga_jual' => $detail['harga_jual'],
                ]);

            
        }

        Schema::enableForeignKeyConstraints();

    }
}
