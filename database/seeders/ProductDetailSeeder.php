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
                'harga_modal' => 5000,
                'harga_jual' => 8000,
            ],
            [
                'product_id' => 1,
                'variant_id' => 3,
                'harga_modal' => 7000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 2,
                'variant_id' => 1,
                'harga_modal' => 6000,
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
                'variant_id' => 3,
                'harga_modal' => 8000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 4,
                'variant_id' => 1,
                'harga_modal' => 5000,
                'harga_jual' => 8000,
            ],
            [
                'product_id' => 4,
                'variant_id' => 3,
                'harga_modal' => 6000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 5,
                'variant_id' => 3,
                'harga_modal' => 6200,
                'harga_jual' => 10000,
            ],
            [
                'product_id' => 6,
                'variant_id' => 1,
                'harga_modal' => 4500,
                'harga_jual' => 8000,
            ],
            [
                'product_id' => 6,
                'variant_id' => 3,
                'harga_modal' => 5000,
                'harga_jual' => 10000,
            ],
            [
                'product_id' => 7,
                'variant_id' => 3,
                'harga_modal' => 3000,
                'harga_jual' => 4000,
            ],
            [
                'product_id' => 8,
                'variant_id' => 3,
                'harga_modal' => 4000,
                'harga_jual' => 5000,
            ],
            [
                'product_id' => 9,
                'variant_id' => 3,
                'harga_modal' => 5600,
                'harga_jual' => 8000,
            ],
            [
                'product_id' => 10,
                'variant_id' => 1,
                'harga_modal' => 8000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 11,
                'variant_id' => 2,
                'harga_modal' => 9000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 12,
                'variant_id' => 3,
                'harga_modal' => 5000,
                'harga_jual' => 6000,
            ],
            [
                'product_id' => 13,
                'variant_id' => 3,
                'harga_modal' => 4500,
                'harga_jual' => 6000,
            ],
            [
                'product_id' => 14,
                'variant_id' => 3,
                'harga_modal' => 4500,
                'harga_jual' => 6000,
            ],
            [
                'product_id' => 15,
                'variant_id' => 3,
                'harga_modal' => 4500,
                'harga_jual' => 6000,
            ],
            [
                'product_id' => 16,
                'variant_id' => 3,
                'harga_modal' => 4500,
                'harga_jual' => 6000,
            ],
            [
                'product_id' => 17,
                'variant_id' => 1,
                'harga_modal' => 5000,
                'harga_jual' => 8000,
            ],
            [
                'product_id' => 18,
                'variant_id' => 1,
                'harga_modal' => 7000,
                'harga_jual' => 10000,
            ],
            [
                'product_id' => 19,
                'variant_id' => 1,
                'harga_modal' => 7500,
                'harga_jual' => 10000,
            ],
            [
                'product_id' => 20,
                'variant_id' => 1,
                'harga_modal' => 9000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 21,
                'variant_id' => 1,
                'harga_modal' => 9000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 22,
                'variant_id' => 2,
                'harga_modal' => 8000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 22,
                'variant_id' => 3,
                'harga_modal' => 10000,
                'harga_jual' => 14000,
            ],
            [
                'product_id' => 23,
                'variant_id' => 2,
                'harga_modal' => 13000,
                'harga_jual' => 17000,
            ],
            [
                'product_id' => 23,
                'variant_id' => 3,
                'harga_modal' => 15000,
                'harga_jual' => 20000,
            ],
            [
                'product_id' => 24,
                'variant_id' => 2,
                'harga_modal' => 10000,
                'harga_jual' => 14000,
            ],
            [
                'product_id' => 24,
                'variant_id' => 3,
                'harga_modal' => 16000,
                'harga_jual' => 22000,
            ],
            [
                'product_id' => 24,
                'variant_id' => 11,
                'harga_modal' => 15000,
                'harga_jual' => 20000,
            ],
            [
                'product_id' => 25,
                'variant_id' => 2,
                'harga_modal' => 5000,
                'harga_jual' => 10000,
            ],
            [
                'product_id' => 25,
                'variant_id' => 8,
                'harga_modal' => 7000,
                'harga_jual' => 14000,
            ],
            [
                'product_id' => 26,
                'variant_id' => 4,
                'harga_modal' => 7000,
                'harga_jual' => 10000,
            ],
            [
                'product_id' => 26,
                'variant_id' => 8,
                'harga_modal' => 9000,
                'harga_jual' => 14000,
            ],
            [
                'product_id' => 26,
                'variant_id' => 6,
                'harga_modal' => 8500,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 27,
                'variant_id' => 4,
                'harga_modal' => 8000,
                'harga_jual' => 12000,
            ],
            [
                'product_id' => 27,
                'variant_id' => 8,
                'harga_modal' => 11000,
                'harga_jual' => 16000,
            ],
            [
                'product_id' => 27,
                'variant_id' => 9,
                'harga_modal' => 10000,
                'harga_jual' => 15000,
            ],
            [
                'product_id' => 27,
                'variant_id' => 6,
                'harga_modal' => 9500,
                'harga_jual' => 14000,
            ],
            [
                'product_id' => 27,
                'variant_id' => 10,
                'harga_modal' => 11500,
                'harga_jual' => 17000,
            ],
            [
                'product_id' => 28,
                'variant_id' => 4,
                'harga_modal' => 9000,
                'harga_jual' => 13000,
            ],
            [
                'product_id' => 28,
                'variant_id' => 8,
                'harga_modal' => 13000,
                'harga_jual' => 18000,
            ],
            [
                'product_id' => 28,
                'variant_id' => 6,
                'harga_modal' => 10500,
                'harga_jual' => 15000,
            ],
            [
                'product_id' => 28,
                'variant_id' => 9,
                'harga_modal' => 11000,
                'harga_jual' => 16000,
            ],
            [
                'product_id' => 28,
                'variant_id' => 10,
                'harga_modal' => 12500,
                'harga_jual' => 18000,
            ],
            [
                'product_id' => 29,
                'variant_id' => 4,
                'harga_modal' => 5500,
                'harga_jual' => 8000,
            ],
            [
                'product_id' => 29,
                'variant_id' => 5,
                'harga_modal' => 6500,
                'harga_jual' => 9000,
            ],
            [
                'product_id' => 29,
                'variant_id' => 6,
                'harga_modal' => 6500,
                'harga_jual' => 9000,
            ],
            [
                'product_id' => 29,
                'variant_id' => 7,
                'harga_modal' => 7000,
                'harga_jual' => 10000,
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
