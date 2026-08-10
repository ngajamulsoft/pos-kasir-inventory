<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\cms\About;
use App\Models\cms\Footer;
use App\Models\cms\Header;
use App\Models\cms\ImageSlider;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $header = Header::first();
        $imageSliders = ImageSlider::all();
        $about = About::first();
        $footer = Footer::all();
        return view('frontend.home',compact('header','imageSliders','about','footer'));
    }
}
