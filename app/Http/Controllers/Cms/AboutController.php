<?php

namespace App\Http\Controllers\cms;

use App\Http\Controllers\Controller;
use App\Models\cms\About;
use App\Models\cms\ImageSlider;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(){
        $sliders = ImageSlider::all();
        $about = About::first();
        return view('cms.about.index',compact(['sliders','about']));
    }

    public function sliderEdit($id){
        $slider = ImageSlider::find($id);
        return view('cms.about.slider-edit',compact('slider'));
    }

    public function sliderUpdate(Request $request,$id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ],[
            'image.required' => 'Please select an image.',
            'image.image' => 'The selected file must be an image.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
            'image.max' => 'The image may not be greater than 2MB.',
        ]);

        $slider = ImageSlider::find($id);
        if($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('assets/images/blog'), $imageName);
            $slider->image =  'assets/images/blog/' . $imageName;
        }
        $slider->title = $request->title;
        $slider->description = $request->description;
        $slider->save();
        return redirect()->route('cms.about.index')->with([
            'message'=>'Slider updated successfully.',
            'type' => 'success'
            ]);
    }

    public function aboutEdit($id){
        $about = About::find($id);
        return view('cms.about.about-edit',compact('about'));
    }

    public function aboutUpdate(Request $request,$id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ],[
            'title.required' => 'Please enter a title.',
            'description.required' => 'Please enter a description.',
        ]);

        $about = About::find($id);
        $about->title = $request->title;
        $about->description = $request->description;
        $about->save();
        return redirect()->route('cms.about.index')->with([
            'message'=>'About section updated successfully.',
            'type' => 'success'
            ]);
    }
}
