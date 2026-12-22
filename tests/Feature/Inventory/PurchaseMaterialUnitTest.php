<?php

namespace Tests\Feature\Inventory;

use App\Livewire\Inventory\Purchase;
use App\Models\RawMaterial;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Purchase as PurchaseModel;
use App\Models\PurchaseItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PurchaseMaterialUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_selecting_a_material_updates_its_unit_in_the_purchase_item(): void
    {
        RawMaterial::create([
            'name' => 'Tepung',
            'code' => 'TPG-001',
            'unit' => 'kg',
            'is_active' => true,
        ]);

        Livewire::test(Purchase::class)
            ->call('openCreate')
            ->set('itemSearch.0', 'Tepung')
            ->assertSet('purchaseItems.0.unit', 'kg')
            ->assertSee('kg')
            ->assertSeeHtml('wire:model.live.debounce.300ms="itemSearch.0"');
    }

    public function test_paid_purchase_item_updates_stock_and_creates_movement(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create([
            'name' => 'Supplier Utama',
            'is_active' => true,
        ]);
        $material = RawMaterial::create([
            'name' => 'Gula',
            'code' => 'GLA-001',
            'unit' => 'kg',
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user);

        $purchase = PurchaseModel::create([
            'number' => 'PO-TEST-0001',
            'supplier_id' => $supplier->id,
            'supplier_name' => $supplier->name,
            'purchase_date' => '2026-12-20',
            'payment_method' => 'cash',
            'status' => 'paid',
            'total' => 50000,
            'user_id' => $user->id,
        ]);

        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'raw_material_id' => $material->id,
            'quantity' => 10,
            'unit_price' => 5000,
            'subtotal' => 50000,
        ]);

        $this->assertDatabaseHas('raw_materials', [
            'id' => $material->id,
            'stock' => 15,
            'last_purchase_price' => 5000,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'raw_material_id' => $material->id,
            'user_id' => $user->id,
            'quantity' => 10,
            'reference_type' => 'purchase',
            'reference_id' => $purchase->id,
            'stock_before' => 5,
            'stock_after' => 15,
        ]);

        $movement = StockMovement::first();
        $this->assertNotNull($movement);
        $this->assertSame($purchase->id, $movement->purchase->id);
        $this->assertCount(1, $purchase->stockMovements()->get());
    }
}
