<?php

namespace App\Livewire\Pos;

use App\Facades\Cart;
use Livewire\Component;
use Livewire\Attributes\On;
class CartNav extends Component
{
    public $cartTotal = 0;

    public function mount(){
        $this->updateCartTotal();
    }
    public function render()
    {
        return view('livewire.pos.cart-nav');
    }

    // #[On('addToCart')]
    #[On('updateCart')]
    public function updateCartTotal(): void
    {
        $this->cartTotal = count(Cart::get()['products']);
    }
}
