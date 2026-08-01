<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\cms\Header;
use Illuminate\Http\Request;

class HeaderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $header = Header::first();
        return view('Cms.header.index',compact('header'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit(string $id)
    {
        $header = Header::find($id);
        return view('Cms.header.edit',compact('header'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
           'title1' => 'required|max:255',
           'title2' => 'required|max:255',
           'subtitle' => 'required|max:255',
        ],[
            'title1.required' => 'Judul 1 tidak boleh kosong.',
            'title2.required' => 'Judul 2 tidak boleh kosong.',
            'subtitle.required' => 'Sub Judul tidak boleh kosong.',
        ]);
        $header = Header::find($id);
        $header->update($request->all());
        return redirect()->route('cms.header.index')->with([
            'message' => 'Header updated successfully',
            'type' => 'success'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
