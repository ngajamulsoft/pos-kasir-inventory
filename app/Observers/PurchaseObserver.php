<?php

namespace App\Observers;

use App\Models\Purchase;
use App\Models\StockMovement;
use App\Services\StockMovementService;

class PurchaseObserver
{
    public function __construct(
        protected StockMovementService $stockMovementService
        ){}

    public function created(Purchase $purchase): void
    {
        // hanya catat stock jika status paid/partial
        if(in_array($purchase->status,['paid','partial'])){
            $this->stockMovementService->recordPurchase($purchase);
        }
    }
    

    /**
     * Handle the Purchase "updated" event.
     */
    public function updated(Purchase $purchase): void
    {
        // status berubah ke paid lalu catat stok
        if($purchase->isDirty('status')
            && $purchase->status === 'paid'
            && $purchase->getOriginal('status') === 'unpaid'){
            $this->stockMovementService->recordPurchase($purchase);

        }

        // status berubah ke cancelled lalu catat retur stok
        if($purchase->isDirty('status') && $purchase->status === 'canceled'){
            $this->stockMovementService->recordPurchaseReturn($purchase);
        }
    }


    /**
     * Handle the Purchase "deleted" event.
     */
    public function deleted(Purchase $purchase): void
    {
        // softdelete - reverse kalau sebelumnya sudah paid
        if(in_array($purchase->status,['paid','partial'])){
            $this->stockMovementService->recordPurchaseReturn($purchase);
        }
    }

    /**
     * Handle the Purchase "restored" event.
     */
    public function restored(Purchase $purchase): void
    {
        if(in_array($purchase->status,['paid','partial'])){
            $this->stockMovementService->recordPurchase($purchase);
        }
    }

    /**
     * Handle the Purchase "force deleted" event.
     */
    public function forceDeleted(Purchase $purchase): void
    {
        //
    }

    private function recordStockMovements(Purchase $purchase, string $action)
    {
        $purchase->load('purchaseItems.rawMaterial');
        foreach ($purchase->purchaseItems as $item)
            {
                $material = $item->rawMaterial;
                $stockBefore = $material->stock ?? 0;
                $stockAfter = $stockBefore + $item->quantity;

                // update raw_material stock
                $material->increment('stock',$item->quantity);
                $material->update(['last_purchase_price'=> $item->unit_price]);

                // catat ke stok movement
                StockMovement::create([
                    
                ]);
            }
    }

   
}
