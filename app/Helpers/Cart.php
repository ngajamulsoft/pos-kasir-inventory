<?php

namespace App\Helpers;

use App\Models\Product;
use App\Models\ProductDetail;

class Cart
{
    public function __construct()
    {
        if($this->get()===null){
            $this->set($this->empty());
        }
    }

    public function set($cart){
        request()->session()->put('cart',$cart);
    }

    public function get()
    {
        return request()->session()->get('cart');
    }

    public function empty(){
        return [
            'products'=>[],
            'invoice_number'=>null,
        ];

    }

    public function add(ProductDetail $product_detail){
        $cart = $this->get();
        $product_detail->qty = 1;
        array_push($cart['products'], $product_detail);
        $this->set($cart);
    }

    public function remove($product_detail)
    {
        $cart = $this->get();
        array_splice(
            $cart['products'],
            array_search(
                $product_detail,
                array_column(
                    $cart['products'],
                    'id'
                )
            ),
            1
        );
        $this->set($cart);
    }

    public function clear(){
        $this->set($this->empty());
    }


    
}