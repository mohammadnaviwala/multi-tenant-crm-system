<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run()
    {
        
        $demoTenant = Tenant::create([
            'name' => 'Demo Company',
            'subdomain' => 'demo',
            'email' => 'demo@company.com',
            'phone' => '+1234567890',
            'is_active' => true,
            'subscription_ends_at' => now()->addYear(),
        ]);
        
      
        $adminRole = Role::where('slug', 'admin')->first();
        $managerRole = Role::where('slug', 'manager')->first();
        $salesRole = Role::where('slug', 'sales')->first();
        
       
        User::create([
            'name' => 'Demo Admin',
            'email' => 'admin@demo.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'tenant_id' => $demoTenant->id,
            'phone' => '+1234567890',
            'is_active' => true,
        ]);
        
       
        User::updateOrCreate([
            'name' => 'Demo Manager',
            'email' => 'manager@demo.com',
            'password' => Hash::make('password'),
            'role_id' => $managerRole->id,
            'tenant_id' => $demoTenant->id,
            'phone' => '+1234567891',
            'is_active' => true,
        ]);
        
        
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "Sales Rep {$i}",
                'email' => "sales{$i}@demo.com",
                'password' => Hash::make('password'),
                'role_id' => $salesRole->id,
                'tenant_id' => $demoTenant->id,
                'phone' => "+123456789" . (1 + $i),
                'is_active' => true,
            ]);
        }
    }
}