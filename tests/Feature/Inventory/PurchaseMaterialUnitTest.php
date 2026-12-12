<?php

namespace Tests\Feature\Inventory;

use App\Livewire\Inventory\Purchase;
use App\Models\RawMaterial;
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
}
