<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::paginate(10);
        return view('categories.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try{
            if(request()->user()->hasRole(['superadmin']))
            {
                return view('categories.create');
            }else{
                return redirect()->route('products.categories.index')->with([
                    'message' => 'You are not authorized to access this page',
                    'type' => 'danger'
                ]);
            }
        }catch(ModelNotFoundException $e){
            return redirect()->route('admin.dashboard')->with([
                'message' => 'Category not found',
                'type' => 'danger'
            ]);
        }
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ],[
            'name.required' => 'Nama Category tidak boleh kosong.',
            'name.unique' => 'Nama Category sudah digunakan.',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('products.categories.index')->with([
            'message'=>'Category created successfully',
            'type'=>'success'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        try{
            // $category = Category::findOrFail($id);
            if(
                request()->user()->hasRole(['superadmin'])
            ){
                return view('products.categories.edit',compact('category'));
            }else{
                return redirect()->route('products.categories.index')->with([
                    'message' => 'You are not authorized to access this page',
                    'type' => 'danger'
                ]);
            }
        }catch(ModelNotFoundException $e){
            return redirect()->route('admin.dashboard')->with([
                'message' => 'Category not found',
                'type' => 'danger'
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
        ],[
            'name.required' => 'Nama Category tidak boleh kosong.',
            'name.unique' => 'Nama Category sudah digunakan.',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('products.categories.index')->with([
            'message'=>'Category updated successfully',
            'type'=>'success'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        

        try{
            if(request()->user()->hasRole(['superadmin'])){
                $category = Category::findOrFail($id);
                if ($category->products()->exists()) {
                    return redirect()->route('products.categories.index')->with([
                        'message' => 'Kategori masih digunakan oleh produk.',
                        'type' => 'danger',
                    ]);
                }

                $category->delete();

                return redirect()->route('products.categories.index')->with([
                    'message' => 'Category deleted successfully',
                    'type' => 'success',
                ]);
            }else{
                return redirect()->route('products.categories.index')->with([
                    'message' => 'You are not authorized to access this page',
                    'type' => 'danger'
                ]);
            }
        }catch(ModelNotFoundException $e){
            return redirect()->route('admin.dashboard')->with([
                'message' => 'Variant not found',
                'type' => 'danger'
            ]);
        }
    }
}
