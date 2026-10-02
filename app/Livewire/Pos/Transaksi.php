<?php

namespace App\Livewire\Pos;

use App\Facades\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetail;
use Livewire\Component;
use Livewire\Attributes\On;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class Transaksi extends Component
{
    public $search='';
    public $limit=10;
    public $category_id = '';
    public $selectedCategory = 'all';
    public $cart;
    public $cartItems=[];
    public $tanggal_transaksi;
    // public $detailId;
    // protected $paginationTheme = 'bootstrap';
    public function mount(){

        $this->tanggal_transaksi = Carbon::today()->format('Y-m-d');

        $this->cart = Cart::get();
        $this->cartItems;
        $this->loadCartItems();
    }
    public function updatedSearch()
    {
        
        $this->limit = 10;
    }

    public function loadMore(){
        $this->limit += 10;
    }

    public function filterCategory($category){
        $this->selectedCategory = $category;
        $this->limit=10;
    }
    public function render()
    {
        $categories = Category::all();
        $query = Product::query()
            ->with(['category','product_details'])
            ->where('is_active',true)
            ->when($this->selectedCategory != 'all', function($query){
                $query->whereHas('category',function($q){
                    $q->where('name',$this->selectedCategory);
                });
            })
            ->when($this->search,function($query){
                $query->where('name','like','%'.$this->search.'%');
            });

        $totalProducts = (clone $query)->count();
        $products = $query->latest()->limit($this->limit)->get();

        return view('livewire.pos.transaksi',compact('categories','products','totalProducts'));
    }
    #[On('addToCart')]
    public function addToCart($detailId){
        $detail = ProductDetail::with(['product','variant'])
            ->findOrFail($detailId);
        $cart = Cart::get();
        Cart::add($detail);

        $this->loadCartItems();

        $this->dispatch('updateCart');
    }

    #[On('updateCart')]
    public function loadCartItems(){
        $this->cartItems = collect(Cart::get()['products'])
        ->groupBy('product_id')
        ->map->count()
        ->toArray();
    }

    // public function updatedTanggalTransaksi($value)
    // {
    // //    dd($value);
    //     $this->dispatch(
    //         'tanggal-transaksi-updated',
    //         tanggal: $value
    //     );
    // }
}
