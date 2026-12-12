<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('purchases')->truncate();
        $purchases = [
            [
                'number' => 'PO-001',
                'supplier_id' => 1,
                'purchase_date' => '2023-11-01',
                'payment_method' => 'cash',
                'status' => 'paid',
                'total' => 1000000,
                'notes' => 'Pembelian bahan baku A',
                'user_id' => 1,
            ],
            [
                'number' => 'PO-002',
                'supplier_id' => 2,
                'purchase_date' => '2023-11-05',
                'payment_method' => 'transfer',
                'status' => 'unpaid',
                'total' => 500000,
                'notes' => 'Pembelian bahan baku B',
                'user_id' => 1,
            ],
            [
                'number' => 'PO-003',
                'supplier_id' => 1,
                'purchase_date' => '2023-11-10',
                'payment_method' => 'credit',
                'status' => 'partial',
                'total' => 750000,
                'notes' => null,
                'user_id' => 1,
            ],
        ];

        $supplierNames = DB::table('suppliers')->pluck('name', 'id')->all();
        foreach ($purchases as &$purchase) {
            $supplierId = $purchase['supplier_id'];
            if (!array_key_exists($supplierId, $supplierNames)) {
                throw new \RuntimeException("Supplier with ID {$supplierId} was not found.");
            }

            $purchase['supplier_name'] = $supplierNames[$supplierId];
        }
        unset($purchase);

        DB::table('purchases')->insert($purchases);
        Schema::enableForeignKeyConstraints();
    }
}
