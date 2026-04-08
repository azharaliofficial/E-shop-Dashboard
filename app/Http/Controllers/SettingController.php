<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Register;

class SettingController extends Controller
{

    public function edit()
    {
        $admin = Auth::user();
        return view('admin.settingpage', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $user = Register::find(Auth::id());

        $request->validate([
            'fullname' => 'required|string|max:255',
            'identity'=>'required',
            'username' => 'required|string|unique:users_registers,username,' . $user->id,
            'email'    => 'required|email|unique:users_registers,email,' . $user->id,
            'profile_photo' => 'required|nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                Storage::disk('public')->delete('profiles/' . $user->profile_photo);
            }
            $fileName = time() . '.' . $request->profile_photo->extension();
            $request->file('profile_photo')->storeAs('profiles', $fileName, 'public');
            $user->profile_photo = $fileName;
        }

        $user->fullname = $request->fullname;
        $user->username = $request->username;
        $user->email    = $request->email;
        $user->identity   = $request->identity;

        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed', 
        ], [
            'new_password.confirmed' => 'New password and confirmation do not match!',
            'new_password.min' => 'Password must be at least 8 characters.',
        ]);

        $user = \App\Models\Register::find(Auth::id());

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Invalid Credentials!']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }
}
