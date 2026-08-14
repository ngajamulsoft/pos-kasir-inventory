<?php

namespace App\Livewire\Frontend;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Livewire\Attributes\On;
class MenuProduct extends Component
{
    use WithPagination;
    #[Url(except:'')]
    public $search = '';
    public $paginate = 30;

    public $selectedCategory = 'all';
    protected $paginationTheme = 'bootstrap';

    public function updatedSearch()
    {
        $this->resetPage();
    }
    public function filterCategory($category){
        $this->selectedCategory = $category;
    }
    public function render()
    {
        $categories = Category::all();
        $products = Product::query()
            ->with(['category','product_details'])
            ->where('is_active',true)
            ->when($this->selectedCategory != 'all', function($query){
                $query->whereHas('category',function($q){
                    $q->where('name',$this->selectedCategory);
                });
            })
            ->when($this->search,function($query){
                $query->where('name','like','%'.$this->search.'%');
            })
            ->latest()
            ->paginate($this->paginate);
        return view('livewire.frontend.menu-product',compact('categories','products'));
    }
}
