<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;
class VariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $variants = Variant::orderBy('name')->paginate(10);
        return view('variants.index',compact('variants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try{
            if(request()->user()->hasRole(['superadmin']))
            {
                return view('variants.create');
            }else{
                return redirect()->route('variants.index')->with([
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:variants,name',
        ],[
            'name.required' => 'Nama variant tidak boleh kosong.',
            'name.unique' => 'Nama variant sudah digunakan.',
        ]);
       
        Variant::create([
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
        ]);

        return redirect()->route('products.variants.index')->with([
            'message'=>'Variant created successfully',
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
    public function edit(Variant $variant)
    {
        try{
            // $variant = Variant::findOrFail($id);
            if(request()->user()->hasRole(['superadmin']))
            {
                return view('variants.edit',compact(['variant']));
            }else{
                return redirect()->route('products.variants.index')->with([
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

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:variants,name,' . $id,
        ],[
            'name.required' => 'Nama variant tidak boleh kosong.',
            'name.unique' => 'Nama variant sudah digunakan.',
        ]);
        $variant = Variant::findOrFail($id);
        $variant->update([
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
        ]);

        return redirect()->route('products.variants.index')->with([
            'message'=>'Variant created successfully',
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
                $variant = Variant::findOrFail($id);
                $variant->delete();
                return redirect()->route('products.variants.index')->with([
                    'message' => 'Variant deleted successfully',
                    'type' => 'success'
                ]);
            }else{
                return redirect()->route('products.variants.index')->with([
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
