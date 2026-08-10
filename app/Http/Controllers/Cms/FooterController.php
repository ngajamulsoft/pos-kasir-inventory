<?php

namespace App\Http\Controllers\cms;

use App\Http\Controllers\Controller;
use App\Models\cms\Footer;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function index()
    {
        $footers = Footer::all();
        return view('cms.footer.index', compact('footers'));
    }

    public function edit(int $id)
    {
        $footer = Footer::findOrFail($id);
        return view('cms.footer.edit', compact('footer'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'required|string|max:255',
        ]);

        $footer = Footer::findOrFail($id);
        $footer->update($request->all());

        return redirect()->route('cms.footer.index')->with([
            'message' => 'Footer updated successfully!',
            'type' => 'success'
        ]);
    }
}

