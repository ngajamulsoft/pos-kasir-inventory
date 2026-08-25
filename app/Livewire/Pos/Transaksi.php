<?php

namespace App\Livewire\Pos;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;

class Transaksi extends Component
{
    public $search='';
    public $limit=10;
    public $category_id = '';
    public $selectedCategory = 'all';
    // protected $paginationTheme = 'bootstrap';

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
}
