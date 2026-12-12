<?php

namespace App\Livewire\Product;

use App\Helpers\Toast;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\Variant;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


use Livewire\Attributes\On;
class Create extends Component
{
    use WithFileUploads;
    use WithPagination;
    public $image;
    public $category;
    public $name;
    public $description;

    public $details = [];
    public function mount(){
        

        

        $this->details[] = [
            'variant_id' => '',
            'harga_modal' => '',
            'harga_jual' => ''
        ];
    }

    public function addDetail()
    {
        $this->details[] = [
            'variant_id' => '',
            'harga_modal' => '',
            'harga_jual' => ''
        ];
    }

    public function removeDetail($index)
    {
        unset($this->details[$index]);
        $this->details = array_values($this->details);
        if(count($this->details)==0){
            $this->addDetail();
        }
    }
    public function render()
    {
        $variants = Variant::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $products =Product::with('category','product_details')->get();
        return view('livewire.product.create',[
            'products'=>$products,
            'categories'=>$categories,
            'variants'=>$variants
        ]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }
    public function store(){
        $this->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'name' => 'required|string|max:255|unique:products,name',
            'category'=>'required',
            'details'=>'required|array|min:1',
            'details.*.variant_id' => 'required',
            'details.*.harga_modal' => 'required | numeric',
            'details.*.harga_jual' => 'required | numeric',
  
        ],[
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpeg, jpg, atau png.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',

            'name.required' => 'Nama produk wajib diisi.',
            'name.max' => 'Nama produk maksimal 255 karakter.',
            'name.unique' => 'Nama produk tidak boleh sama.',
            'category.required' => 'Kategori wajib dipilih.',

            'details.required' => 'Minimal harus memiliki satu varian.',

            'details.*.variant_id.required' => 'Variant wajib dipilih.',
            'details.*.harga_modal.required' => 'Harga modal wajib diisi.',
            'details.*.harga_modal.numeric' => 'Harga modal harus berupa angka.',
            'details.*.harga_jual.required' => 'Harga jual wajib diisi.',
            'details.*.harga_jual.numeric' => 'Harga jual harus berupa angka.',
        ]);

        foreach($this->details as $index => $detail){
            if($detail['harga_modal']>$detail['harga_jual']){
                $this->addError('details.'.$index.'.harga_modal', 'Harga modal tidak boleh lebih besar dari harga jual.');
                return;
            }
        }

        $variants = collect($this->details)->pluck('variant_id');

        if ($variants->duplicates()->isNotEmpty()) {
            $this->addError('details', 'Variant tidak boleh sama.');
            Toast::error($this, 'Variant tidak boleh sama.');
            return;
        }
        DB::transaction(function(){

            if($this->image){

                $fileName = Str::uuid().'.'.$this->image->getClientOriginalExtension();
                Image::read($this->image->getRealPath())
                    ->resize(200,200)
                    ->save(public_path('assets/images/product/'.$fileName));
                
                    // ---- simpan product---- 
                    $product = Product::create([
                        'category_id'=>$this->category,
                        'name'=>$this->name,
                        'slug'=>Str::slug($this->name),
                        'description'=>$this->description,
                        'image'=> 'assets/images/product/'.$fileName,
                        
                    ]);
        
                    // ---- simpan product details----
        
                    foreach($this->details as $detail){
                        ProductDetail::create([
        
                        'product_id'=>$product->id,
        
                        'variant_id'=>$detail['variant_id'],
        
                        'harga_modal'=>$detail['harga_modal'],
        
                        'harga_jual'=>$detail['harga_jual'],
        
                        ]);
                    }
            }else{
                // ---- simpan product---- 
                    $product = Product::create([
                        'category_id'=>$this->category,
                        'name'=>$this->name,
                        'slug'=>Str::slug($this->name),
                        'description'=>$this->description,
                        
                    ]);
        
                    // ---- simpan product details----
        
                    foreach($this->details as $detail){
                        ProductDetail::create([
        
                        'product_id'=>$product->id,
        
                        'variant_id'=>$detail['variant_id'],
        
                        'harga_modal'=>$detail['harga_modal'],
        
                        'harga_jual'=>$detail['harga_jual'],
        
                        ]);
                    }
            }        

        });
        $this->dispatch('productCreated');
        $this->reset();


    }

    

 
}
