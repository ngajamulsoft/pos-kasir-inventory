<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RawMaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('raw_materials')->truncate();
        $rawMaterials = [
            [
                'name' => 'Bahan Baku A',
                'code' => 'BB001',
                'unit' => 'kg',
                'stock' => 100.00,
                'min_stock' => 50.00,
                'last_purchase_price' => 10000.00,
                'notes' => 'Catatan untuk Bahan Baku A',
                'is_active' => true,
            ],
            [
                'name' => 'Bahan Baku B',
                'code' => 'BB002',
                'unit' => 'g',
                'stock' => 200.00,
                'min_stock' => 100.00,
                'last_purchase_price' => 15000.00,
                'notes' => 'Catatan untuk Bahan Baku B',
                'is_active' => true,
            ],
            [
                'name' => 'Bahan Baku C',
                'code' => 'BB003',
                'unit' => 'l',
                'stock' => 50.00,
                'min_stock' => 25.00,
                'last_purchase_price' => 20000.00,
                'notes' => 'Catatan untuk Bahan Baku C',
                'is_active' => false,
            ],  
        ];
        DB::table('raw_materials')->insert($rawMaterials);
        Schema::enableForeignKeyConstraints();
    }
}

              
