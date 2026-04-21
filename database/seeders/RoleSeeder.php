<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        
        $permissions = [
            ['name' => 'View Users', 'slug' => 'view-users', 'module' => 'users'],
            ['name' => 'Create Users', 'slug' => 'create-users', 'module' => 'users'],
            ['name' => 'Edit Users', 'slug' => 'edit-users', 'module' => 'users'],
            ['name' => 'Delete Users', 'slug' => 'delete-users', 'module' => 'users'],
            ['name' => 'View Roles', 'slug' => 'view-roles', 'module' => 'roles'],
            ['name' => 'Create Roles', 'slug' => 'create-roles', 'module' => 'roles'],
            ['name' => 'Edit Roles', 'slug' => 'edit-roles', 'module' => 'roles'],
            ['name' => 'Delete Roles', 'slug' => 'delete-roles', 'module' => 'roles'],
            ['name' => 'View Tenants', 'slug' => 'view-tenants', 'module' => 'tenants'],
            ['name' => 'Create Tenants', 'slug' => 'create-tenants', 'module' => 'tenants'],
            ['name' => 'Edit Tenants', 'slug' => 'edit-tenants', 'module' => 'tenants'],
            ['name' => 'Delete Tenants', 'slug' => 'delete-tenants', 'module' => 'tenants'],
            ['name' => 'View Leads', 'slug' => 'view-leads', 'module' => 'leads'],
            ['name' => 'Create Leads', 'slug' => 'create-leads', 'module' => 'leads'],
            ['name' => 'Edit Leads', 'slug' => 'edit-leads', 'module' => 'leads'],
            ['name' => 'Delete Leads', 'slug' => 'delete-leads', 'module' => 'leads'],
            ['name' => 'View Deals', 'slug' => 'view-deals', 'module' => 'deals'],
            ['name' => 'Create Deals', 'slug' => 'create-deals', 'module' => 'deals'],
            ['name' => 'Edit Deals', 'slug' => 'edit-deals', 'module' => 'deals'],
            ['name' => 'Delete Deals', 'slug' => 'delete-deals', 'module' => 'deals'],
            ['name' => 'View Reports', 'slug' => 'view-reports', 'module' => 'reports'],
        ];
        
        foreach ($permissions as $permission) {
            Permission::create($permission);
        }
        
        
        $adminRole = Role::create([
            'name' => 'Administrator',
            'slug' => 'admin',
            'description' => 'Full system access',
        ]);
        
        $managerRole = Role::create([
            'name' => 'Manager',
            'slug' => 'manager',
            'description' => 'Manage team and assignments',
        ]);
        
        $salesRole = Role::create([
            'name' => 'Sales Representative',
            'slug' => 'sales',
            'description' => 'Manage leads and deals',
        ]);
        
      
        $adminRole->permissions()->sync(Permission::all()->pluck('id'));
        
       
        $managerPermissions = Permission::whereIn('slug', [
            'view-leads', 'create-leads', 'edit-leads',
            'view-deals', 'create-deals', 'edit-deals',
            'view-reports'
        ])->get()->pluck('id');
        $managerRole->permissions()->sync($managerPermissions);
        
        
        $salesPermissions = Permission::whereIn('slug', [
            'view-leads', 'create-leads', 'edit-leads',
            'view-deals', 'create-deals', 'edit-deals'
        ])->get()->pluck('id');
        $salesRole->permissions()->sync($salesPermissions);
    }
}