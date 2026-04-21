<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Your account is inactive'])->withInput();
        }

        if (!$user->tenant || !$user->tenant->is_active) {
            return back()->withErrors(['email' => 'Tenant inactive'])->withInput();
        }

        Auth::login($user, $request->has('remember'));
        
     
        session(['tenant_id' => $user->tenant_id]);
        
        $user->update(['last_login_at' => now()]);

        if ($user->role->slug === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if ($user->role->slug === 'manager') {
            return redirect()->route('manager.dashboard');
        }
        return redirect()->route('sales.dashboard');
    }

    public function logout(Request $request)
    {
        // Clear tenant_id from session
        session()->forget('tenant_id');
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}