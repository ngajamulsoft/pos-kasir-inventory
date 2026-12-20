<?php

namespace App\Observers;

use App\Models\PurchaseItem;
use App\Services\StockMovementService;

class PurchaseItemObserver
{
    public function __construct(
        protected StockMovementService $stockMovementService
    ) {}

    public function created(PurchaseItem $item): void
    {
        $purchase = $item->purchase;

        if (in_array($purchase->status, ['paid', 'partial'], true)) {
            $this->stockMovementService->recordPurchaseItem($purchase, $item);
        }
    }

    public function deleted(PurchaseItem $item): void
    {
        $purchase = $item->purchase;

        if (in_array($purchase->status, ['paid', 'partial'], true)) {
            $this->stockMovementService->recordPurchaseItemReturn($purchase, $item);
        }
    }
}
