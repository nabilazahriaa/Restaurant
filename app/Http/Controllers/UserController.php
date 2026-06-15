<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    public function create() {
        return view('users.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:6|confirmed',
            'role'      => 'required|in:admin,pembeli',
            'phone'     => 'required|string|max:15',
            'address'   => 'nullable|string',
        ]);

        User::create ([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'phone'     => $request->phone,
            'address'   => $request->address,
        ]);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);   

        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'role'      => 'required|in:admin,pembeli',
            'phone'     => 'required|string|max:15',
            'address'   => 'nullable|string',
        ]);

        $data = [
            'name'      => $request->name,
            'email'     => $request->email,
            'role'      => $request->role,
            'phone'     => $request->phone,
            'address'   => $request->address,
        ];

        if ($request->filled('password'))
            {
                $request->validate([
                    'password'  => 'min:6|confirmed',
                ]);
                $data['password'] = Hash::make($request->password);
            }

        $user->update($data);

        return redirect()->route('users.index')
                         ->with('success', 'Data user berhasil diperbarui!');
    }

    public function destroy($id) {
        
        $user = User::findOrFail($id);

        if ($user->id == auth()->id()) {
            return redirect()->route('users.index')
                             ->with('error', 'Akun gagal dihapus!');
        }

        $user->delete();

        return redirect()->route('users.index')
                         ->with('success', 'Akun berhasil dihapus!');
    }
}
