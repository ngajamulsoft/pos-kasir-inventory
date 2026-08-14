<?php

namespace App\Livewire\Frontend;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;

class HomeProduct extends Component
{
    public $selectedCategory = 'all';

    public function filterCategory($category){
        $this->selectedCategory = $category;
    }


    public function render()
    {
        $categories = Category::all();
        $products = Product::query()
            ->with(['category','product_details'])
            ->where('is_favorite',true)
            ->where('is_active',true)
            ->when($this->selectedCategory != 'all', function($query){
                $query->whereHas('category',function($q){
                    $q->where('name',$this->selectedCategory);
                });
            })
            ->latest()
            ->limit(12)
            ->get();
        return view('livewire.frontend.home-product', compact('categories', 'products'));
    }
}
