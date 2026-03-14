<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'super_admin') {
            return redirect('/admin/dashboard')->with('error', 'Akses ditolak.');
        }
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'super_admin') {
            return redirect('/admin/dashboard')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,super_admin',
        ]);

        User::create([
            'name' => $request->username,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        if (Auth::user()->role !== 'super_admin') {
            return redirect('/admin/dashboard')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'role' => 'required|in:admin,super_admin',
            'password' => 'nullable|string|min:8',
            'current_password' => 'nullable',
        ]);

        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password lama user tersebut salah.']);
            }
        }

        $data = [
            'name' => $request->username,
            'username' => $request->username,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (Auth::user()->role !== 'super_admin') {
            return redirect('/admin/dashboard')->with('error', 'Akses ditolak.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus diri sendiri.');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

    public function resetPassword(Request $request, User $user)
    {
        if (Auth::user()->role !== 'super_admin') {
            return redirect('/admin/dashboard')->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'password' => 'required|string|min:8',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password user ' . $user->username . ' berhasil direset.');
    }
}
