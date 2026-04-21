<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role', 'tenant');
        
        if ($request->has('role')) {
            $query->where('role_id', $request->role);
        }
        
        if ($request->has('tenant')) {
            $query->where('tenant_id', $request->tenant);
        }
        
        $users = $query->latest()->paginate(20);
        $roles = Role::all();
        $tenants = Tenant::all();
        
        return view('admin.users.index', compact('users', 'roles', 'tenants'));
    }

    public function create()
    {
        $roles = Role::all();
        $tenants = Tenant::where('is_active', true)->get();
        
        return view('admin.users.create', compact('roles', 'tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
            'tenant_id' => 'required|exists:tenants,id',
            'phone' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'tenant_id' => $request->tenant_id,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.users.index')
                        ->with('success', 'User created successfully');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $tenants = Tenant::where('is_active', true)->get();
        
        return view('admin.users.edit', compact('user', 'roles', 'tenants'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'tenant_id' => 'required|exists:tenants,id',
            'phone' => 'nullable|string',
        ]);

        $user->update($request->only(['name', 'email', 'role_id', 'tenant_id', 'phone']));
        
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.users.index')
                        ->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete yourself');
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
                        ->with('success', 'User deleted successfully');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        
        return back()->with('success', 'User status updated');
    }
}