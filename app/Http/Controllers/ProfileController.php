<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    //halaman profile
    public function index()
    {
        $user = auth()->user();
        return view('profile.index', compact('user'));
    }

    //edit profil
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    //update profile
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users, email' . $user->id,
            'phone'     => 'required|string|max:15',
            'address'   => 'nullable|string',
        ]);

        $user->update([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'address'   => $request->address,
        ]);

        return redirect()->route('profile.index')
                         ->with('success', 'Profil berhasil diupdate!');
    }

    public function changePasswordForm()
    {
        return view('profile.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password'  => 'required',
            'new_password'      => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        //cek password lama
        if (!Hash::check($request->current_password, $user->password)) 
            {
                return back()->withErrors(['current_password' => 'password salah!']);
            }

        //update password
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('profile.index')
                         ->with('success', 'Password berhasil diubah!');
    }
}
