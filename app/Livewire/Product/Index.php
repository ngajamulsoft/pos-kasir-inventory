<?php

namespace App\Livewire\Product;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    #[Url(except:'')]
    public $search = '';
    public $paginate = 10;
    public $perPage = 5;
    public $category_id = '';
    public $formVisible = false;
    public $formUpdate;
    public $selectedProduct;
    public $editProductId;

    public $sortBy = 'created_at';
    public $sortDir = 'DESC';

    protected $paginationTheme = 'bootstrap';

    public function setSortBy($sortByField)
    {
        if($this->sortBy === $sortByField)
            {
                $this->sortDir = ($this->sortDir == "ASC") ? "DESC" : "ASC";
            }
        $this->sortBy = $sortByField;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }
    public function toggleActivate($prductId){
        $product = Product::find($prductId);
        $product->update([
            'is_active' =>!$product->is_active
        ]);
        $product->refresh();
    }

    public function toggleFavorite($productId){
        $product = Product::find($productId);
        $product->update([
            'is_favorite' => !$product->is_favorite
        ]);
        $product->refresh();
    }
    public function render()
    {
        // ========== cara 1 ================
        // $products = Product::with(['category','product_details'])
        //     ->when($this->search,function($query){
        //         $query->where('name','like','%'.$this->search.'%');
        //     })
        //     ->latest()
        //     ->paginate($this->paginate);

        // ========== cara 2 menggunakan scopeSearch pada Model ============
        $products = Product::search($this->search)
            ->orderBy($this->sortBy,$this->sortDir)
            ->paginate($this->perPage);

        return view('livewire.product.index',
        [
            'products'=>$products,
        ]);
    }

    #[On('formClose')]
    public function formCloseHandler(){
        $this->formVisible = false;
        $this->formUpdate = false;
    }

    public function createProduct(){
        $this->formVisible = true;
        $this->formUpdate = false;
    }

    #[On('productCreated')]
    public function productCreatedHandler(){
        $this->formVisible = false;
        session()->flash('message', 'Product created successfully.');
        session()->flash('type', 'success');
    }

    #[On('productUpdated')]
    public function productUpdatedHandler(){
        $this->formVisible = false;
        session()->flash('message', 'Product updated successfully.');
        session()->flash('type', 'success');
    }
    public function showDetail($productId){

        $this->selectedProduct = Product::with(['category','product_details.variant'])->findOrFail($productId);
    }

    public function closeDetail()
    {
        $this->selectedProduct = null;
    }

    public function editProduct($productId)
    {
        $this->formVisible= true;
        $this->formUpdate=true;
        $this->editProductId = $productId;


    }

    public function deleteProduct($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return;
        }

        $product->delete();

        session()->flash('message', 'Product deleted successfully.');
        session()->flash('type', 'success');
    }
}
