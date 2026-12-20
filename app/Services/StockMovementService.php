<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\RawMaterial;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockMovementService
{
    public function recordPurchase(Purchase $purchase)
    {
        foreach($purchase->purchaseItems as $item){
            $this->recordPurchaseItem($purchase, $item);
        }
    }

    public function recordPurchaseItem(Purchase $purchase, PurchaseItem $item)
    {
        $this->createMovement([
            'raw_material_id' => $item->raw_material_id,
            'reference_type' => 'purchase',
            'reference_id' => $purchase->id,
            'quantity' => $item->quantity,
            'unit_price' => $item->unit_price,
            'movement_date' => $purchase->purchase_date,
            'notes' => "Pembelian dari {$purchase->supplier->name}",
        ]);
    }

    public function recordPurchaseReturn(Purchase $purchase)
    {
        foreach($purchase->purchaseItems as $item){
            $this->recordPurchaseItemReturn($purchase, $item);
        }
    }

    public function recordPurchaseItemReturn(Purchase $purchase, PurchaseItem $item)
    {
        $this->createMovement([
            'raw_material_id' => $item->raw_material_id,
            'reference_type' => 'purchase_return',
            'reference_id' => $purchase->id,
            'quantity' => -$item->quantity,
            'unit_price' => $item->unit_price,
            'movement_date' => $purchase->purchase_date,
            'notes' => "Retur/Batal pembelian dari {$purchase->supplier->name}",
        ]);
    }

    public function recordAdjustment(RawMaterial $material, float $quantity, string $movementDate, ?string $notes = null)
    {
        $this->createMovement([
            'raw_material_id' => $material->id,
            'reference_type' => 'adjustment',
            'reference_id' => null,
            'quantity' => $quantity,
            'unit_price' => null,
            'movement_date' => $movementDate,
            'notes' => $notes ?? 'Koreksi stok manual',
        ]);
    }

     private function createMovement(array $data):void
    {
        $material = RawMaterial::lockForUpdate()->findOrFail($data['raw_material_id']);
        
        $stockBefore = $material->stock ?? 0;
        $stockAfter = $stockBefore + $data['quantity'];

        if($stockAfter < 0 && !in_array($data['reference_type'],['adjustment','waste'])){
            throw new \Exception("Stock {$material->name} tidak mencukupi. Stok: {$stockBefore}, Keluar : {$data['quantity']}");
        }

         DB::transaction(function() use($material, $stockBefore, $stockAfter, $data){
             $material->update(['stock' => $stockAfter]);

             if($data['reference_type'] === 'purchase'){
                 $material->update(['last_purchase_price' =>$data['unit_price']]);
             }

             StockMovement::create([
                 'raw_material_id' => $data['raw_material_id'],
                 'user_id' => Auth::id(),
                 'quantity' => $data['quantity'],
                 'unit_price' => $data['unit_price'] ?? null,
                 'reference_type' => $data['reference_type'],
                 'reference_id' => $data['reference_id'],
                 'movement_date' => $data['movement_date'],
                 'stock_before' => $stockBefore,
                 'stock_after' => $stockAfter,
                 'note' => $data['notes'] ?? null,
             ]);
         });
        
    }
}