<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\Lead;
use App\Models\User;

class LeadSeeder extends Seeder
{
    public function run()
    {
        $tenant = Tenant::where('subdomain', 'demo')->first();
        if (!$tenant) return;
        
        $salesReps = User::where('tenant_id', $tenant->id)
                         ->where('role_id', function($query) {
                             $query->select('id')
                                   ->from('roles')
                                   ->where('slug', 'sales');
                         })
                         ->get();
        
        if ($salesReps->isEmpty()) return;
        
        $companies = ['Acme Inc', 'Tech Corp', 'Global Solutions', 'Innovate Ltd', 'Prime Industries'];
        $statuses = ['new', 'contacted', 'qualified', 'lost', 'converted'];
        $sources = ['website', 'referral', 'social_media', 'email', 'call'];
        
        for ($i = 1; $i <= 50; $i++) {
            Lead::create([
                'name' => "Lead {$i}",
                'email' => "lead{$i}@example.com",
                'phone' => "+123456789{$i}",
                'company' => $companies[array_rand($companies)],
                'position' => ['CEO', 'Manager', 'Director', 'VP Sales'][array_rand(['CEO', 'Manager', 'Director', 'VP Sales'])],
                'status' => $statuses[array_rand($statuses)],
                'source' => $sources[array_rand($sources)],
                'notes' => "This is a sample lead for demonstration purposes.",
                'assigned_to' => $salesReps->random()->id,
                'created_by' => $salesReps->random()->id,
                'tenant_id' => $tenant->id,
                'score' => rand(0, 100),
                'converted_at' => rand(0, 1) ? now()->subDays(rand(1, 30)) : null,
                'created_at' => now()->subDays(rand(1, 60)),
            ]);
        }
    }
}