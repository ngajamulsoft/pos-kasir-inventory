<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\RawMaterial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PurchaseItemSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil data yang sudah ada
        $purchases = Purchase::all();
        $rawMaterials = RawMaterial::all();

        // Validasi: pastikan ada data master
        if ($purchases->isEmpty()) {
            $this->command->warn('Tidak ada data Purchase. Jalankan PurchaseSeeder dulu.');
            return;
        }

        if ($rawMaterials->isEmpty()) {
            $this->command->warn('Tidak ada data RawMaterial. Jalankan RawMaterialSeeder dulu.');
            return;
        }

        $this->command->info("Membuat Purchase Items untuk {$purchases->count()} purchase(s) dan {$rawMaterials->count()} raw material(s)...");

        // Hapus data lama (opsional, untuk idempotency)
        PurchaseItem::truncate();

        $itemsCreated = 0;

        foreach ($purchases as $purchase) {
            // Setiap purchase punya 3-7 item random
            $itemCount = fake()->numberBetween(3, 7);
            
            // Pilih raw materials random (unique per purchase)
            $selectedMaterials = $rawMaterials->random(min($itemCount, $rawMaterials->count()));

            foreach ($selectedMaterials as $material) {
                $quantity = fake()->randomFloat(2, 10, 500); // 10 - 500
                $unitPrice = fake()->randomFloat(2, 5000, 200000); // 5k - 200k
                $subtotal = round($quantity * $unitPrice, 2);

                PurchaseItem::create([
                    'purchase_id'      => $purchase->id,
                    'raw_material_id'  => $material->id,
                    'quantity'         => $quantity,
                    'unit_price'       => $unitPrice,
                    'subtotal'         => $subtotal,
                ]);

                $itemsCreated++;
            }
        }

        // Update total di table purchases agar konsisten
        $this->updatePurchaseTotals();

        $this->command->info("Berhasil membuat {$itemsCreated} Purchase Items.");
    }

    private function updatePurchaseTotals(): void
    {
        Purchase::each(function ($purchase) {
            $total = $purchase->purchaseItems()->sum('subtotal');
            $purchase->updateQuietly(['total' => $total]);
        });
    }
}
