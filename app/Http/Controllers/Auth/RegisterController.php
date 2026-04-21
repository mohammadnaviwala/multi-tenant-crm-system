<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'company_name' => 'required|string|max:255',
            'subdomain' => 'required|string|alpha_dash|unique:tenants,subdomain',
            'phone' => 'nullable|string',
        ]);

       
        $tenant = Tenant::create([
            'name' => $request->company_name,
            'subdomain' => Str::slug($request->subdomain),
            'email' => $request->email,
            'phone' => $request->phone,
            'is_active' => true,
            'subscription_ends_at' => now()->addDays(30),
        ]);

        
        $adminRole = Role::where('slug', 'admin')->first();

        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $adminRole->id,
            'tenant_id' => $tenant->id,
            'phone' => $request->phone,
            'is_active' => true,
        ]);

        
        Auth::login($user);

        return redirect()->route('admin.dashboard')
                        ->with('success', 'Registration successful! Welcome to your CRM.');
    }
}