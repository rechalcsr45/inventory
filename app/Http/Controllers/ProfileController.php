<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

use App\Models\User;


class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
         if ($user->role === 'owner') {
        return view('owner.profile', compact('user'));
        } else {
            return view('admin.profile', compact('user'));
        }
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:8|confirmed',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            
        ]);

        $user = Auth::user();
        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        try {
            // Update nama dan email
            $user->name = $request->name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;

            // Update password jika diisi
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            if ($request->hasFile('photo')) {
                if ($user->photo) {
                    Storage::delete('public/photos/' . $user->photo);
                }
    
                $filename = time() . '.' . $request->photo->getClientOriginalExtension();
                $request->photo->storeAs('public/photos', $filename);
    
                $user->photo = $filename;
            }    
            
            $user->save();

            return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
