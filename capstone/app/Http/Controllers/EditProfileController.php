<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EditProfileController extends Controller
{
    public function index(){

        $user = User::find(Auth::id());
        return view('edit-profile',compact('user'));
    }

    public function update(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('profile_pictures'), $imageName);
        $user->image = $imageName;
    }

    $user->name = $request->name;
    
    $user->save();

    return redirect()->route('edit.profile')->with('success', 'Profile updated successfully');
}

public function updatePassword(Request $request)
{
    $request->validate([
        'old_password' => 'required',
        'new_password' => 'required|min:8|confirmed',
    ], [
        'old_password.required' => 'Please enter your old password.',
        'new_password.required' => 'Please enter a new password.',
        'new_password.min' => 'The new password must be at least 8 characters.',
        'new_password.confirmed' => 'The new password and confirmation do not match.',
    ]);

    $user = Auth::user();

    // Check if old password matches
    if (!Hash::check($request->old_password, $user->password)) {
        return back()->withErrors(['old_password' => 'Old password is incorrect.']);
    }

    // Update password
    $user->password = Hash::make($request->new_password);
    $user->save();

    return back()->with('success', 'Password updated successfully.');
}

}
