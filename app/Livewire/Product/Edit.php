<?php

namespace App\Livewire\Product;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\Variant;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\Attributes\On;
class Edit extends Component
{
    use WithFileUploads;
    use WithPagination;
    public $oldImage;
    public $image;
    public $category;
    public $name;
    public $description;
    public $productVariants = [];
    public $harga_modal;
    public $harga_jual;
    public $details = [];
    public $productId;
    public function mount($productId){
        $product = Product::with('product_details')->findOrFail($productId);
        $this->oldImage = $product->image;
        $this->image = null;
        $this->category = $product->category_id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->productId = $product->id;
        $this->details = $product->product_details->map(function($detail){
            return [
                'id' => $detail->id,
                'variant_id' => $detail->variant_id,
                'harga_modal' => $detail->harga_modal,
                'harga_jual' => $detail->harga_jual
            ];
        })->toArray();

    }
    public function addDetail()
    {
        $this->details[] = [
            'id' => null,
            'variant_id' => '',
            'harga_modal' => '',
            'harga_jual' => ''
        ];
    }

    public function removeDetail($index)
    {
        $id = $this->details[$index]['id']??null;
        if($id){
            ProductDetail::where('id',$id)->delete();
        }
        unset($this->details[$index]);

        $this->details = array_values($this->details);
        
        if(count($this->details)==0){
            $this->addDetail();
        }
        $this->dispatch('productDetailDeleted');

    }
    public function render()
    {   $variants = Variant::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $products = Product::with('category','product_details')->get();
        return view('livewire.product.edit',compact(['products','categories','variants']));
    }



    public function update(){

        $this->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'name' => 'required|string|max:255|unique:products,name,'.$this->productId,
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
            'name.unique' => 'Nama produk sudah digunakan.',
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
            return;
        }

        DB::transaction(function(){
           $product = Product::findOrFail($this->productId);
           $imagePath = $product->image;
           if($this->image){
            if($imagePath && file_exists(public_path($imagePath))){
                unlink(public_path($imagePath));
            }
            $fileName = Str::uuid().'.'.$this->image->getClientOriginalExtension();
            Image::read($this->image->getRealPath())
                ->resize(200,200)
                ->save(public_path('assets/images/product/'.$fileName));

            $imagePath = 'assets/images/product/'.$fileName;
            }

            $product->update([
                'category_id'=>$this->category,
                'name'=>$this->name,
                'slug'=>Str::slug($this->name),
                'description'=>$this->description,
                'image'=>$imagePath
            ]);
            
            foreach ($this->details as $detail) {

                if (!empty($detail['id'])) {

                    ProductDetail::findOrFail($detail['id'])->update([
                        'variant_id'  => $detail['variant_id'],
                        'harga_modal' => $detail['harga_modal'],
                        'harga_jual'  => $detail['harga_jual'],
                    ]);

                } else {

                    ProductDetail::create([
                        'product_id'  => $this->productId,
                        'variant_id'  => $detail['variant_id'],
                        'harga_modal' => $detail['harga_modal'],
                        'harga_jual'  => $detail['harga_jual'],
                    ]);

                }

            }

           
        });
        $this->dispatch('productUpdated');
        $this->reset();
    }
    #[On('productDetailDeleted')]
    public function productDetailDeletedHandler(){
    session()->flash('message', 'Product Detail Deleted successfully.');
    session()->flash('type', 'success');
    }
}
