<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserProfile;
use Carbon\Carbon;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Storage;
class UserProfileController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $profile = UserProfile::where('user_id', $user->id)->first();
        return view('admin.user-profile.index',compact(['user','profile']));
    }

    public function edit()
    {
        $user = Auth::user();
        $profile = $user->profile;
        return view('admin.user-profile.edit',compact('user','profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required | string',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'address' => 'nullable | string',
            'phone' => 'nullable|string|max:20',
        ]);

        $data = [
            'address' => $request->address,
            'phone' => $request->phone,
        ];
        
        if($request->hasFile('image')){
            if($user->profile?->image ){
                unlink(public_path($user->profile->image));
            }

            $image = $request->file('image');
            $name = hexdec(uniqid()). '.' . $image->getClientOriginalExtension();

            Image::read($image)
                ->resize(200,200)
                ->save(public_path('assets/images/user/'.$name));

            $data['image'] = 'assets/images/user/'.$name;

        }
        $user->update([
            'name' => $request->name,
            'email'=> $request->email,
            ]);
        $user->profile()->updateOrCreate(
           [],
           $data
        );
        return redirect()->route('user.profile.index')
        ->with([
            'message' => 'Profile updated successfully',
            'type' => 'success'
        ]);
    }
}
