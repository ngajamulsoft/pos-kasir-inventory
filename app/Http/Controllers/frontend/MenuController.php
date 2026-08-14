<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\cms\Footer;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $footer = Footer::all();
        return view('frontend.menu', compact('footer'));
    }
}
