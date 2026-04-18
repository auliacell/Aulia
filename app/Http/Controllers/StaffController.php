<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Owner bisa lihat staff mereka
        if ($user->role === 'owner') {
            $staffs = User::where('role', '!=', 'superadmin')
                         ->where('role', '!=', 'owner')
                         ->get();
        } else {
            abort(403);
        }

        return view('staff.index', ['staffs' => $staffs]);
    }

    public function create()
    {
        if (Auth::user()->role !== 'owner') {
            abort(403);
        }

        return view('staff.create', [
            'permissionGroups' => User::getGroupedPermissions(),
            'permissionPresets' => User::getPermissionPresets(),
            'permissionPresetMap' => User::getPermissionPresetMap(),
        ]);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,kasir',
            'permissions' => ['required', 'array'],
            'permissions.*' => ['required', Rule::in(array_keys(User::getAvailablePermissions()))],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['permissions'] = array_values($validated['permissions']);
        $validated['counter_id'] = Auth::user()->counter_id;

        User::create($validated);

        return redirect()->route('staff.index')->with('success', 'Staff berhasil ditambahkan.');
    }

    public function edit(User $staff)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403);
        }

        if ($staff->role === 'superadmin' || $staff->role === 'owner') {
            abort(403);
        }

        return view('staff.edit', [
            'staff' => $staff,
            'permissionGroups' => User::getGroupedPermissions(),
            'permissionPresets' => User::getPermissionPresets(),
            'permissionPresetMap' => User::getPermissionPresetMap(),
        ]);
    }

    public function update(Request $request, User $staff)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403);
        }

        if ($staff->role === 'superadmin' || $staff->role === 'owner') {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $staff->id,
            'role' => 'required|in:admin,kasir',
            'permissions' => ['required', 'array'],
            'permissions.*' => ['required', Rule::in(array_keys(User::getAvailablePermissions()))],
        ]);

        $validated['permissions'] = array_values($validated['permissions']);

        $staff->update($validated);

        return redirect()->route('staff.index')->with('success', 'Staff berhasil diperbarui.');
    }

    public function destroy(User $staff)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403);
        }

        if ($staff->role === 'superadmin' || $staff->role === 'owner') {
            return back()->with('error', 'Tidak dapat menghapus user ini.');
        }

        $staff->delete();

        return redirect()->route('staff.index')->with('success', 'Staff berhasil dihapus.');
    }
}
