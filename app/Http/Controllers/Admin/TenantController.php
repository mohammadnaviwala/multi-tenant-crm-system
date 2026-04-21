<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::withCount(['users', 'leads', 'deals'])
                        ->latest()
                        ->paginate(20);
        
        return view('admin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('admin.tenants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subdomain' => 'required|string|alpha_dash|unique:tenants,subdomain',
            'email' => 'required|email|unique:tenants,email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'subscription_ends_at' => 'nullable|date',
        ]);

        $tenant = Tenant::create($request->all());

        return redirect()->route('admin.tenants.index')
                        ->with('success', 'Tenant created successfully');
    }

    public function edit(Tenant $tenant)
    {
        return view('admin.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subdomain' => 'required|string|alpha_dash|unique:tenants,subdomain,' . $tenant->id,
            'email' => 'required|email|unique:tenants,email,' . $tenant->id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'subscription_ends_at' => 'nullable|date',
        ]);

        $tenant->update($request->all());

        return redirect()->route('admin.tenants.index')
                        ->with('success', 'Tenant updated successfully');
    }

    public function destroy(Tenant $tenant)
    {
        if ($tenant->users()->count() > 0) {
            return back()->with('error', 'Cannot delete tenant with users');
        }
        
        $tenant->delete();
        
        return redirect()->route('admin.tenants.index')
                        ->with('success', 'Tenant deleted successfully');
    }

    public function toggleStatus(Tenant $tenant)
    {
        $tenant->update(['is_active' => !$tenant->is_active]);
        
        return back()->with('success', 'Tenant status updated');
    }
}