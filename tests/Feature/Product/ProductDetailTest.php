<?php

namespace Tests\Feature\Product;

use App\Livewire\Product\Index;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_clicking_detail_displays_the_product_detail_modal(): void
    {
        $product = Product::create([
            'name' => 'Produk Uji',
            'slug' => 'produk-uji',
            'description' => 'Deskripsi produk',
        ]);

        $component = Livewire::test(Index::class)
            ->call('showDetail', $product->id)
            ->assertSee('Produk Uji')
            ->assertSeeHtml('class="modal fade show d-block"');

        $component
            ->call('closeDetail')
            ->assertSet('selectedProduct', null)
            ->assertDontSeeHtml('id="modalDetail"');
    }
}
