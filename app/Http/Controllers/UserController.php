<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // SuperAdmin dapat melihat semua user, termasuk SuperAdmin lainnya
        // Owner dan admin lainnya tidak dapat melihat SuperAdmin
        if (auth()->user()->role === 'superadmin') {
            $users = User::all();
        } else {
            $users = User::where('role', '!=', 'superadmin')->get();
        }

        return view('users.index', ['users' => $users]);
    }

    public function create()
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $roles = ['owner' => 'Owner', 'admin' => 'Admin', 'kasir' => 'Kasir'];
        if (auth()->user()->role === 'admin') {
            $roles = ['kasir' => 'Kasir'];
        }

        return view('users.create', [
            'roles' => $roles,
            'permissions' => User::getAvailablePermissions(),
        ]);
    }

    public function store(Request $request)
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk membuat user.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:owner,admin,kasir',
            'permissions' => 'required|array',
        ]);

        if (auth()->user()->role === 'admin' && $validated['role'] !== 'kasir') {
            return back()->with('error', 'Admin hanya dapat menambahkan user dengan jabatan Kasir.')->withInput();
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['permissions'] = array_values($validated['permissions']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk edit user.');
        }

        if ($user->role === 'superadmin') {
            abort(403, 'Tidak dapat edit superadmin.');
        }

        if (auth()->user()->role === 'admin' && $user->role === 'owner') {
            abort(403, 'Admin tidak dapat mengedit Owner.');
        }

        $roles = ['owner' => 'Owner', 'admin' => 'Admin', 'kasir' => 'Kasir'];
        if (auth()->user()->role === 'admin') {
            $roles = ['kasir' => 'Kasir'];
        }

        return view('users.edit', [
            'user' => $user,
            'roles' => $roles,
            'permissions' => User::getAvailablePermissions(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk update user.');
        }

        if ($user->role === 'superadmin') {
            abort(403, 'Tidak dapat edit superadmin.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'role' => 'required|in:owner,admin,kasir',
            'permissions' => 'required|array',
        ]);

        if (auth()->user()->role === 'admin' && $validated['role'] !== 'kasir') {
            return back()->with('error', 'Admin hanya dapat mengelola jabatan Kasir.')->withInput();
        }

        $validated['permissions'] = array_values($validated['permissions']);

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk hapus user.');
        }

        if ($user->role === 'superadmin') {
            return back()->with('error', 'Tidak dapat menghapus Superadmin.');
        }

        if (auth()->user()->role === 'admin' && $user->role === 'owner') {
            return back()->with('error', 'Admin tidak dapat menghapus Owner.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
