<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('suppliers')->truncate();
        $suppliers = [
            [
            'name' => 'Supplier A',
                'phone' => '081234567890',
                'address' => 'Jl. Contoh Alamat No. 1',
                'notes' => 'Catatan untuk Supplier A',
                'is_active' => true,
            ],
            [
                'name' => 'Supplier B',
                'phone' => '082345678901',
                'address' => 'Jl. Contoh Alamat No. 2',
                'notes' => 'Catatan untuk Supplier B',
                'is_active' => true,
            ],
            [
                'name' => 'Supplier C',
                'phone' => '083456789012',
                'address' => 'Jl. Contoh Alamat No. 3',
                'notes' => 'Catatan untuk Supplier C',
                'is_active' => false,
            ],  
        ];
        DB::table('suppliers')->insert($suppliers);
        Schema::enableForeignKeyConstraints();
    }
}
