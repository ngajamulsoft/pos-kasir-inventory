<?php

namespace App\Livewire\Pos;

use App\Facades\Cart as FacadesCart;
use App\Models\Transaction;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\On;

class Cart extends Component
{
    public $cart=[];
    public $grandTotal=0;
    public $totalCart=0;
    public $discount=0;
    public $paymentMethods = 'cash';


    public function mount(){
        $this->cart = FacadesCart::get();
        $this->loadCart();
    }
    public function render()
    {
        return view('livewire.pos.cart');
    }

    // #[On('addToCart')]
    #[On('updateCart')]
    public function loadCart(){
        $cart = FacadesCart::get();

        $cart['products'] = $this->groupCartProducts($cart['products']);

        
        $this->cart = $cart;
        $this->calculateGrandTotal();
    }

    public function groupCartProducts($products){
        return collect($products)
            ->groupBy('product_id')
            ->map(function($details){
                return $details
                    ->groupBy('id')
                    ->map(function($items){
                        $detail = $items->first();
                        $qty = $items->count();
                        return [
                            'detail' => $detail,    
                            'qty' => $qty,
                            'subtotal' => $detail->harga_jual * $qty
                        ];
                    })
                    ->values();
            });
    }
    public function removeFromCart($id){
        FacadesCart::remove($id);
        $this->loadCart();
        $this->dispatch('updateCart');
    }

    public function incrementAddCart($id){
        
        $this->dispatch('addToCart',detailId:$id);
    }
                
    public function calculateGrandTotal(){
        $cart = FacadesCart::get();
        $totalCart = collect($cart['products'])->sum('harga_jual');
        $this->totalCart = $totalCart;
        $this->grandTotal = $this->totalCart - $this->discount;
    }

    public function selectPayment($method){
        $cart = FacadesCart::get();
        $cart['payment_method'] = $method;
        FacadesCart::set($cart);
        $this->paymentMethods = $method;
    }
    
    
    
}
