<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();

            // Simpan role ke session
            session(['role' => Auth::user()->role]);

            // Redirect berdasarkan role
            if (Auth::user()->role == 'admin') {
                return redirect()->route('menus.index')
                                ->with('success', 'Selamat datang Admin!');
            } else {
                return redirect()->route('menus.index')
                                ->with('success', 'Selamat datang, '.Auth::user()->name.'!');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah!',
        ]);
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phone'    => 'nullable|string|max:15',
            'address'  => 'nullable|string',
        ]);

        // Bikin user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pembeli',
            'phone'    => $request->phone,
            'address'  => $request->address,
        ]);

        // Otomatis bikin customer
        \App\Models\User::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        // Langsung login
        Auth::login($user);
        session(['role' => $user->role]);

        return redirect()->route('menus.index')
                        ->with('success', 'Selamat datang, '.$request->name.'!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}