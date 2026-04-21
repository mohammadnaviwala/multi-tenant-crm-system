<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        
        $systemTenant = Tenant::create([
            'name' => 'System',
            'subdomain' => 'system',
            'email' => 'system@crm.com',
            'is_active' => true,
        ]);
        
        
        $adminRole = Role::where('slug', 'admin')->first();
        
        
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@crm.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'tenant_id' => $systemTenant->id,
            'is_active' => true,
        ]);
    }
}