<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        $this->callWithErrorHandling(RoleSeeder::class);
        $this->callWithErrorHandling(AdminSeeder::class);
        $this->callWithErrorHandling(DemoUserSeeder::class);
        $this->callWithErrorHandling(LeadSeeder::class);
    }
    
    private function callWithErrorHandling($seeder)
    {
        try {
            $this->call($seeder);
            $this->command->info("✓ {$seeder} completed successfully");
        } catch (\Exception $e) {
            $this->command->error("✗ {$seeder} failed: " . $e->getMessage());
        }
    }
}